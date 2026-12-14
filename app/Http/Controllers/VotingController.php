<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Candidate;
use App\Models\Token;
use App\Models\Vote;
use App\Models\Otp;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Services\IpaymuService;

class VotingController extends Controller
{
    protected IpaymuService $ipaymuService;

    public function __construct(IpaymuService $ipaymuService)
    {
        $this->ipaymuService = $ipaymuService;
    }
    /**
     * Show the landing page.
     */
    public function index(Request $request)
    {
        $query = Event::whereIn('status', ['active', 'closed', 'completed'])
            ->select(['id', 'title', 'slug', 'description', 'banner_image', 'status', 'price', 'start_time', 'end_time', 'created_at'])
            ->withCount(['candidates', 'votes'])
            ->withSum('votes', 'quantity');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('title', 'like', "%{$search}%");
        }

        $activeEvents = $query
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();
        $latestArticles = Article::published()
            ->select(['id', 'title', 'slug', 'excerpt', 'image', 'category', 'author_name', 'views_count', 'published_at', 'created_at'])
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        return view('welcome', compact('activeEvents', 'latestArticles'));
    }

    /**
     * Show the dedicated public news/articles listing page.
     */
    public function listArticles(Request $request)
    {
        $query = Article::published();

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $articles = $query->orderBy('published_at', 'desc')->orderBy('created_at', 'desc')->paginate(10);
        $categories = collect(Cache::remember('article_categories_list', 120, function () {
            return Article::published()->select('category')->distinct()->pluck('category')->all();
        }));
        $featuredArticle = Article::published()->orderBy('published_at', 'desc')->orderBy('created_at', 'desc')->first();
        $popularArticles = Article::published()
            ->select(['id', 'title', 'slug', 'image', 'category', 'views_count', 'published_at', 'created_at'])
            ->orderBy('views_count', 'desc')
            ->take(5)
            ->get();

        return view('voting.articles', compact('articles', 'categories', 'featuredArticle', 'popularArticles'));
    }

    /**
     * Show a single article detail page.
     */
    public function showArticle($slug)
    {
        $article = Article::published()->where('slug', $slug)->firstOrFail();

        // Increment views count safely
        $article->increment('views_count');

        // Recent / Related articles
        $recentArticles = Article::published()
            ->where('id', '!=', $article->id)
            ->orderBy('published_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $popularArticles = Article::published()
            ->select(['id', 'title', 'slug', 'image', 'category', 'views_count', 'published_at', 'created_at'])
            ->orderBy('views_count', 'desc')
            ->take(5)
            ->get();

        return view('voting.article-detail', compact('article', 'recentArticles', 'popularArticles'));
    }

    /**
     * Show the dedicated public events listing page.
     */
    public function listEvents(Request $request)
    {
        $query = Event::withCount(['candidates', 'votes'])
            ->withSum('votes', 'quantity');

        if ($request->filled('status') && in_array($request->input('status'), ['active', 'completed', 'inactive'])) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $events = $query->orderByRaw("CASE WHEN status = 'active' THEN 1 ELSE 2 END")
                        ->orderBy('created_at', 'desc')
                        ->paginate(9);

        return view('voting.events', compact('events'));
    }

    /**
     * Show the about page.
     */
    public function about()
    {
        return view('voting.about');
    }

    /**
     * Show the FAQ page.
     */
    public function faq()
    {
        return view('voting.faq');
    }

    /**
     * Show the Terms & Conditions page.
     */
    public function terms()
    {
        return view('voting.terms');
    }

    /**
     * Show the Refund Policy page.
     */
    public function refundPolicy()
    {
        return view('voting.refund-policy');
    }

    /**
     * Show the Contact page.
     */
    public function contact()
    {
        return view('voting.contact');
    }

    /**
     * Show the event voting ballot (optionally pre-selecting a specific team/candidate via direct QR link).
     */
    public function showEvent($slug, $candidate = null)
    {
        $event = Event::where('slug', $slug)->firstOrFail();

        // Load only needed columns for categories and candidates
        $event->load([
            'categories:id,event_id,name,slug,sort_order',
            'candidates:id,event_id,category_id,name,candidate_number,photo',
            'candidates.category:id,name,slug',
        ]);

        $preselectedCandidate = null;
        if ($candidate !== null) {
            $preselectedCandidate = $event->candidates->firstWhere('id', (int) $candidate);
            if (!$preselectedCandidate) {
                abort(404);
            }
        }

        $endedCategoryWinners = collect();
        if ($event->hasEnded() && $event->show_results !== 'never') {
            $rankedCandidates = $event->candidates()
                ->with('category:id,name,slug')
                ->withSum('votes', 'quantity')
                ->get()
                ->sortByDesc(fn($c) => (int) ($c->votes_sum_quantity ?? 0))
                ->values();

            if ($event->categories->isNotEmpty()) {
                $grouped = $rankedCandidates->groupBy('category_id');
                $endedCategoryWinners = $event->categories->map(function ($cat) use ($grouped) {
                    $catList = ($grouped->get($cat->id) ?? collect())
                        ->sortByDesc(fn($c) => (int) ($c->votes_sum_quantity ?? 0))
                        ->values();
                    $catTotal = (int) $catList->sum(fn($c) => (int) ($c->votes_sum_quantity ?? 0));

                    return [
                        'name' => $cat->name,
                        'slug' => $cat->slug,
                        'total_votes' => $catTotal,
                        'top3' => $catList->take(3)->values()->map(function ($c, $idx) use ($catTotal) {
                            $v = (int) ($c->votes_sum_quantity ?? 0);
                            return [
                                'rank' => $idx + 1,
                                'candidate_number' => sprintf('%02d', $c->candidate_number),
                                'name' => $c->name,
                                'photo' => $c->photo,
                                'votes' => $v,
                                'percent' => $catTotal > 0 ? round(($v / $catTotal) * 100, 1) : 0,
                            ];
                        })->all(),
                    ];
                });
            } elseif ($rankedCandidates->isNotEmpty()) {
                $overallTotal = (int) $rankedCandidates->sum(fn($c) => (int) ($c->votes_sum_quantity ?? 0));
                $endedCategoryWinners = collect([[
                    'name' => 'Klasemen Utama',
                    'slug' => null,
                    'total_votes' => $overallTotal,
                    'top3' => $rankedCandidates->take(3)->values()->map(function ($c, $idx) use ($overallTotal) {
                        $v = (int) ($c->votes_sum_quantity ?? 0);
                        return [
                            'rank' => $idx + 1,
                            'candidate_number' => sprintf('%02d', $c->candidate_number),
                            'name' => $c->name,
                            'photo' => $c->photo,
                            'votes' => $v,
                            'percent' => $overallTotal > 0 ? round(($v / $overallTotal) * 100, 1) : 0,
                        ];
                    })->all(),
                ]]);
            }
        }

        return view('voting.event', compact('event', 'preselectedCandidate', 'endedCategoryWinners'));
    }

    /**
     * Request OTP for email-based voting.
     */
    public function requestOtp(Request $request, $slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();

        if (!$event->isOpen()) {
            return response()->json([
                'success' => false,
                'message' => 'Voting untuk event ini sedang ditutup atau belum dimulai.',
            ], 422);
        }

        $request->validate([
            'email' => 'required|email',
        ]);

        $email = strtolower(trim($request->input('email')));

        // Prevent double voting check before sending OTP
        $voterIdentifier = sha1($email);
        $hasVoted = Vote::where('event_id', $event->id)
            ->where('voter_identifier', $voterIdentifier)
            ->where('payment_status', 'completed')
            ->exists();

        if ($hasVoted) {
            return response()->json([
                'success' => false,
                'message' => 'Email ini sudah digunakan untuk memilih dalam event ini.',
            ], 422);
        }

        // Generate cryptographically secure 6-digit OTP code
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Delete any existing OTPs for this email in this event
        Otp::where('email', $email)->where('event_id', $event->id)->delete();

        // Create new OTP
        Otp::create([
            'email' => $email,
            'code' => $code,
            'event_id' => $event->id,
            'expires_at' => now()->addMinutes(10),
        ]);

        // Only expose/log OTP in local development mode
        if (app()->environment('local')) {
            Log::info("Local Voting OTP for {$email} in event #{$event->id}: {$code}");
            session()->put('last_otp_code_' . str_replace('.', '_', $email), $code);
        }

        return response()->json([
            'success' => true,
            'message' => 'OTP berhasil dikirim ke email Anda. Silakan periksa kotak masuk.',
            'mock' => app()->environment('local') ? $code : null,
        ]);
    }

    /**
     * Submit vote.
     */
    public function submitVote(Request $request, $slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();

        if (!$event->isOpen()) {
            return back()->withErrors(['voting' => 'Voting untuk event ini sedang ditutup atau belum dimulai.']);
        }

        $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
        ]);

        $candidateId = $request->input('candidate_id');
        $candidate = Candidate::with('category')->where('id', $candidateId)->where('event_id', $event->id)->firstOrFail();

        // 1. Paid Voting Flow (Direct Payment with Quantity)
        if ($event->price > 0) {
            $request->validate([
                'name' => 'nullable|string|max:120',
                'quantity' => 'required|integer|min:1|max:10000',
            ]);

            $name = trim(strip_tags((string) $request->input('name', '')));
            if ($name === '') {
                $name = 'Pendukung Anonim';
            }

            $quantity = (int) $request->input('quantity');
            $voterIdentifier = hash('sha256', strtolower($name) . '|' . Str::uuid());

            $amount = (int) $event->price * $quantity;
            $paymentRef = 'EV-VOTE-' . strtoupper(Str::random(12));

            // Create Vote transaction
            $vote = Vote::create([
                'event_id' => $event->id,
                'candidate_id' => $candidate->id,
                'voter_name' => $name,
                'voter_identifier' => $voterIdentifier,
                'payment_status' => 'pending',
                'amount' => $amount,
                'payment_ref' => $paymentRef,
                'payment_url' => null,
                'quantity' => $quantity,
                'voted_at' => now(),
            ]);

            // Record vote ownership in the voter's session to prevent IDOR on checkout/status endpoints
            $ownedIds = (array) session('owned_vote_ids', []);
            $ownedIds[] = (int) $vote->id;
            session()->put('owned_vote_ids', array_slice(array_values(array_unique($ownedIds)), -25));

            // Request Direct QRIS from iPaymu
            $qrisData = $this->ipaymuService->createDirectQris($vote, $candidate, $event, $name, $quantity);
            if ($qrisData) {
                $vote->update([
                    'ipaymu_trx_id' => isset($qrisData['transaction_id']) ? (string) $qrisData['transaction_id'] : $vote->ipaymu_trx_id,
                    'ipaymu_fee' => (float) ($qrisData['fee'] ?? 0),
                    'qr_image' => $qrisData['qr_image'] ?? null,
                    'qr_string' => $qrisData['qr_string'] ?? null,
                    'payment_url' => $qrisData['qr_image'] ?? null,
                    'payment_expired_at' => !empty($qrisData['expired']) ? date('Y-m-d H:i:s', strtotime($qrisData['expired'])) : now()->addHours(24),
                ]);
            } else {
                // Fallback to standard checkout URL if direct QRIS is not available
                $paymentUrl = $this->ipaymuService->createCheckoutUrl($vote, $candidate, $event, $name, $quantity);
                if ($paymentUrl) {
                    $vote->update(['payment_url' => $paymentUrl]);
                }
            }

            return redirect()->route('vote.pay', $vote->id);
        }

        // 2. Free Voting Flow (price == 0) — atomic transaction with row locking to prevent double-voting
        $request->validate([
            'voting_type' => 'required|in:public_email,token_only',
        ]);

        if ($event->voting_type === 'public_email') {
            $request->validate([
                'email' => 'required|email',
                'otp' => 'required|string|size:6',
            ]);
        } else {
            $request->validate([
                'token' => 'required|string|max:64',
            ]);
        }

        $result = DB::transaction(function () use ($request, $event, $candidate) {
            $email = null;
            $otp = null;
            $token = null;

            if ($event->voting_type === 'public_email') {
                $email = strtolower(trim($request->input('email')));
                $otpCode = trim($request->input('otp'));

                $otp = Otp::where('email', $email)
                    ->where('event_id', $event->id)
                    ->lockForUpdate()
                    ->first();

                if (!$otp || $otp->isExpired() || !hash_equals((string) $otp->code, $otpCode)) {
                    return ['error_field' => 'otp', 'error_message' => 'Kode OTP salah atau telah kedaluwarsa.'];
                }

                $voterIdentifier = sha1($email);
            } else {
                $tokenCode = trim($request->input('token'));
                $voterIdentifier = sha1($tokenCode);

                $token = Token::where('event_id', $event->id)
                    ->where('code', $tokenCode)
                    ->lockForUpdate()
                    ->first();

                if (!$token) {
                    return ['error_field' => 'token', 'error_message' => 'Kode Token tidak valid.'];
                }

                if ($token->is_used) {
                    return ['error_field' => 'token', 'error_message' => 'Kode Token ini sudah pernah digunakan.'];
                }
            }

            // Double check vote uniqueness inside lock (completed votes only)
            $hasVoted = Vote::where('event_id', $event->id)
                ->where('voter_identifier', $voterIdentifier)
                ->where('payment_status', 'completed')
                ->lockForUpdate()
                ->exists();

            if ($hasVoted) {
                if ($otp) {
                    $otp->delete();
                }
                return ['error_field' => 'email', 'error_message' => 'Anda sudah memberikan suara untuk event ini.'];
            }

            $voterName = auth()->check()
                ? auth()->user()->name
                : ($email ? explode('@', $email)[0] : 'Voter Token #' . substr($voterIdentifier, 0, 6));

            Vote::create([
                'event_id' => $event->id,
                'candidate_id' => $candidate->id,
                'voter_name' => $voterName,
                'voter_identifier' => $voterIdentifier,
                'payment_status' => 'completed',
                'amount' => 0,
                'payment_ref' => null,
                'quantity' => 1,
                'voted_at' => now(),
            ]);

            if ($event->voting_type === 'public_email' && $otp) {
                $otp->delete();
            } elseif ($token) {
                $token->update([
                    'is_used' => true,
                    'voted_at' => now(),
                ]);
            }

            return ['ok' => true, 'email' => $email];
        });

        if (!empty($result['error_field'])) {
            return back()->withErrors([$result['error_field'] => $result['error_message']])->withInput();
        }

        if (!empty($result['email'])) {
            session()->forget('last_otp_code_' . str_replace('.', '_', $result['email']));
        }

        session()->put('voted_event_' . $event->id, true);
        $redirectRoute = $candidate->category
            ? route('event.results.category', ['slug' => $event->slug, 'categorySlug' => $candidate->category->slug])
            : route('event.results', $event->slug);
        return redirect($redirectRoute)->with('success', 'Suara Anda berhasil dikirim! Terima kasih atas partisipasi Anda.');
    }

    /**
     * Check whether the current visitor may view results for the given event.
     */
    protected function resolveResultsAccess(Event $event): array
    {
        if ($event->show_results === 'always') {
            return [true, null];
        }
        if ($event->show_results === 'after_voting' && session()->has('voted_event_' . $event->id)) {
            return [true, null];
        }
        if ($event->show_results === 'after_closed' && $event->status === 'closed') {
            return [true, null];
        }
        if (auth()->check() && auth()->user()->canManageEvent($event)) {
            return [true, null];
        }

        $message = 'Hasil voting untuk event ini tidak dipublikasikan secara umum.';
        if ($event->show_results === 'after_voting') {
            $message = 'Anda harus memberikan suara terlebih dahulu untuk melihat hasil voting.';
        } elseif ($event->show_results === 'after_closed') {
            $message = 'Hasil voting akan dibuka setelah event ini resmi ditutup.';
        }

        return [false, $message];
    }

    /**
     * Build shared leaderboard, KPI, and live feed data for an event (optionally scoped to a category).
     */
    protected function buildResultsData(Event $event, ?EventCategory $selectedCategory = null): array
    {
        $categories = $event->categories()->withCount('candidates')->get();

        $candidatesQuery = $event->candidates()
            ->with('category:id,name,slug')
            ->withSum('votes', 'quantity');

        if ($selectedCategory) {
            $candidatesQuery->where('category_id', $selectedCategory->id);
        }

        $candidates = $candidatesQuery
            ->get()
            ->sortByDesc(fn($c) => $c->votes_sum_quantity ?? 0)
            ->values();

        $candidateIds = $selectedCategory ? $candidates->pluck('id')->all() : null;

        $baseVotesQuery = fn() => $event->votes()->when(
            $selectedCategory !== null,
            fn($q) => empty($candidateIds) ? $q->whereRaw('1 = 0') : $q->whereIn('candidate_id', $candidateIds)
        );

        $totalVotes = (int) $baseVotesQuery()->sum('quantity');
        $totalVoters = (int) $baseVotesQuery()->count();

        // Daily vote trend (7d & 30d, scoped to selected category if any)
        $since30d = now()->subDays(29)->startOfDay();
        $rawDaily = $baseVotesQuery()
            ->where('voted_at', '>=', $since30d)
            ->selectRaw('DATE(voted_at) as vote_date, SUM(quantity) as total_qty')
            ->groupBy('vote_date')
            ->pluck('total_qty', 'vote_date');

        $chart30d = ['labels' => [], 'data' => []];
        for ($i = 29; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i);
            $key = $d->format('Y-m-d');
            $chart30d['labels'][] = $d->format('j M');
            $chart30d['data'][] = (int) ($rawDaily[$key] ?? 0);
        }
        $chart7d = [
            'labels' => array_slice($chart30d['labels'], -7),
            'data' => array_slice($chart30d['data'], -7),
        ];

        $recentVotes = $baseVotesQuery()
            ->with('candidate:id,name,candidate_number,category_id', 'candidate.category:id,name,slug')
            ->latest('voted_at')
            ->take(15)
            ->get();

        $topVoters = $baseVotesQuery()
            ->selectRaw('COALESCE(NULLIF(voter_name, ""), "Pendukung Anonim") as voter_display_name, candidate_id, SUM(quantity) as total_qty, MAX(voted_at) as last_voted')
            ->groupBy('voter_display_name', 'candidate_id')
            ->orderByDesc('total_qty')
            ->with('candidate:id,name,candidate_number')
            ->take(6)
            ->get();

        $categorySummaries = collect();
        if ($categories->isNotEmpty() && !$selectedCategory) {
            $groupedByCat = $candidates->groupBy('category_id');
            $categorySummaries = $categories->map(function ($cat) use ($groupedByCat) {
                $catCandidates = ($groupedByCat->get($cat->id) ?? collect())
                    ->sortByDesc(fn($c) => $c->votes_sum_quantity ?? 0)
                    ->values();
                $catTotalVotes = (int) $catCandidates->sum(fn($c) => (int) ($c->votes_sum_quantity ?? 0));
                $leader = $catCandidates->first();
                $leaderVotes = $leader ? (int) ($leader->votes_sum_quantity ?? 0) : 0;

                $top3 = $catCandidates->take(3)->values()->map(function ($c, $idx) use ($catTotalVotes) {
                    $v = (int) ($c->votes_sum_quantity ?? 0);
                    return [
                        'id' => $c->id,
                        'rank' => $idx + 1,
                        'candidate_number' => sprintf('%02d', $c->candidate_number),
                        'name' => $c->name,
                        'photo' => $c->photo,
                        'votes' => $v,
                        'percent' => $catTotalVotes > 0 ? round(($v / $catTotalVotes) * 100, 1) : 0,
                    ];
                })->all();

                return [
                    'id' => $cat->id,
                    'name' => $cat->name,
                    'slug' => $cat->slug,
                    'candidates_count' => $cat->candidates_count,
                    'total_votes' => $catTotalVotes,
                    'leader_name' => ($leader && $leaderVotes > 0) ? $leader->name : 'Belum ada suara',
                    'leader_number' => $leader ? sprintf('%02d', $leader->candidate_number) : null,
                    'leader_photo' => $leader?->photo,
                    'leader_votes' => $leaderVotes,
                    'leader_percent' => $catTotalVotes > 0 ? round(($leaderVotes / $catTotalVotes) * 100, 1) : 0,
                    'top3' => $top3,
                ];
            });
        }

        return compact('categories', 'selectedCategory', 'candidates', 'totalVotes', 'totalVoters', 'recentVotes', 'topVoters', 'categorySummaries', 'chart7d', 'chart30d');
    }

    /**
     * Show event results (overall or dedicated per-category chart page).
     */
    public function showResults(Request $request, $slug, $categorySlug = null)
    {
        $event = Event::where('slug', $slug)->firstOrFail();

        [$canView, $message] = $this->resolveResultsAccess($event);

        if (!$canView) {
            return view('voting.results', [
                'event' => $event,
                'error' => $message,
                'categories' => collect(),
                'selectedCategory' => null,
                'candidates' => collect(),
                'totalVotes' => 0,
                'totalVoters' => 0,
                'recentVotes' => collect(),
                'topVoters' => collect(),
                'categorySummaries' => collect(),
                'chart7d' => ['labels' => [], 'data' => []],
                'chart30d' => ['labels' => [], 'data' => []],
            ]);
        }

        $targetCategorySlug = $categorySlug ?? $request->query('category');
        $selectedCategory = null;
        if (!empty($targetCategorySlug)) {
            $selectedCategory = $event->categories()
                ->where('slug', $targetCategorySlug)
                ->firstOrFail();
        }

        return view('voting.results', array_merge(['event' => $event], $this->buildResultsData($event, $selectedCategory)));
    }

    /**
     * Lightweight JSON endpoint for live leaderboard updates without full page reloads.
     */
    public function resultsData(Request $request, $slug, $categorySlug = null)
    {
        $event = Event::where('slug', $slug)->firstOrFail();

        [$canView, $message] = $this->resolveResultsAccess($event);
        if (!$canView) {
            return response()->json(['authorized' => false, 'message' => $message], 403);
        }

        $targetCategorySlug = $categorySlug ?? $request->query('category');
        $selectedCategory = null;
        if (!empty($targetCategorySlug)) {
            $selectedCategory = $event->categories()
                ->where('slug', $targetCategorySlug)
                ->first();
        }

        $data = $this->buildResultsData($event, $selectedCategory);
        $totalVotes = $data['totalVotes'];

        return response()->json([
            'authorized' => true,
            'category' => $selectedCategory ? ['id' => $selectedCategory->id, 'name' => $selectedCategory->name, 'slug' => $selectedCategory->slug] : null,
            'total_votes' => $totalVotes,
            'total_voters' => $data['totalVoters'],
            'status' => $event->status,
            'is_open' => $event->isOpen(),
            'candidates' => $data['candidates']->map(function ($c, $index) use ($totalVotes, $event) {
                $votes = (int)($c->votes_sum_quantity ?? 0);
                return [
                    'id' => $c->id,
                    'rank' => $index + 1,
                    'candidate_number' => sprintf('%02d', $c->candidate_number),
                    'name' => $c->name,
                    'photo' => $c->photo ? asset($c->photo) : ($event->banner_image ? asset($event->banner_image) : null),
                    'category_name' => $c->category?->name,
                    'votes' => $votes,
                    'percent' => $totalVotes > 0 ? round(($votes / $totalVotes) * 100, 1) : 0,
                ];
            })->values(),
            'top_voters' => $data['topVoters']->map(function ($v) {
                return [
                    'name' => $v->voter_display_name ?: 'Pendukung Anonim',
                    'candidate_name' => $v->candidate ? $v->candidate->name : '-',
                    'total_qty' => (int)$v->total_qty,
                ];
            })->values(),
            'recent_votes' => $data['recentVotes']->map(function ($v) {
                $displayName = $v->voter_name ?: 'Voter #' . substr($v->voter_identifier, 0, 6);
                return [
                    'display_name' => $displayName,
                    'initial' => strtoupper(substr($displayName, 0, 1)),
                    'candidate_number' => $v->candidate ? sprintf('%02d', $v->candidate->candidate_number) : null,
                    'candidate_name' => $v->candidate ? $v->candidate->name : 'Kandidat',
                    'quantity' => (int)$v->quantity,
                    'time_ago' => $v->voted_at ? $v->voted_at->diffForHumans() : $v->created_at->diffForHumans(),
                ];
            })->values(),
        ]);
    }

    /**
     * Check whether the current session or logged-in admin owns/can access this vote transaction.
     */
    protected function ownsVote(Vote $vote): bool
    {
        $ownedIds = array_map('intval', (array) session('owned_vote_ids', []));
        if (in_array((int) $vote->id, $ownedIds, true)) {
            return true;
        }

        if (auth()->check() && $vote->event && auth()->user()->canManageEvent($vote->event)) {
            return true;
        }

        return false;
    }

    /**
     * Validate that an external QR URL belongs to a trusted iPaymu HTTPS host (SSRF protection).
     */
    protected function isAllowedQrUrl(string $url): bool
    {
        $parts = parse_url($url);
        if (!$parts || ($parts['scheme'] ?? '') !== 'https') {
            return false;
        }

        $host = strtolower($parts['host'] ?? '');
        return $host === 'ipaymu.com' || str_ends_with($host, '.ipaymu.com');
    }

    /**
     * Show the QRIS checkout page.
     */
    public function showPayment($id)
    {
        $vote = Vote::with(['event', 'candidate'])->findOrFail($id);

        if (!$this->ownsVote($vote)) {
            abort(403, 'Anda tidak memiliki akses ke halaman pembayaran ini.');
        }

        if ($vote->payment_status === 'completed') {
            return redirect()->route('event.results', $vote->event->slug)->with('success', 'Pembayaran untuk vote ini sudah selesai.');
        }

        $event = $vote->event;
        $candidate = $vote->candidate;

        // If QR image is missing for some reason, try to generate direct QRIS now
        if (!$vote->qr_image) {
            $qrisData = $this->ipaymuService->createDirectQris($vote, $candidate, $event, $vote->voter_name ?? 'Voter', $vote->quantity);
            if ($qrisData) {
                $vote->update([
                    'qr_image' => $qrisData['qr_image'] ?? null,
                    'qr_string' => $qrisData['qr_string'] ?? null,
                    'payment_url' => $qrisData['qr_image'] ?? null,
                    'payment_expired_at' => !empty($qrisData['expired']) ? date('Y-m-d H:i:s', strtotime($qrisData['expired'])) : now()->addHours(24),
                ]);
            }
        }

        return view('voting.payment', compact('vote', 'event', 'candidate'));
    }

    /**
     * Check vote payment status asynchronously (for AJAX polling).
     */
    public function checkStatus($id)
    {
        $vote = Vote::with(['event', 'candidate.category'])->findOrFail($id);

        if (!$this->ownsVote($vote)) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        $redirectUrl = $vote->candidate?->category
            ? route('event.results.category', ['slug' => $vote->event->slug, 'categorySlug' => $vote->candidate->category->slug])
            : route('event.results', $vote->event->slug);

        return response()->json([
            'status' => $vote->payment_status,
            'is_completed' => ($vote->payment_status === 'completed'),
            'redirect_url' => $redirectUrl,
        ]);
    }

    /**
     * Stream and force download of the QRIS image.
     */
    public function downloadQr($id)
    {
        $vote = Vote::with('event')->findOrFail($id);

        if (!$this->ownsVote($vote)) {
            abort(403, 'Anda tidak memiliki akses ke QRIS transaksi ini.');
        }

        $qrUrl = $vote->qr_image ?? (filter_var($vote->payment_url, FILTER_VALIDATE_URL) ? $vote->payment_url : null);
        $binaryData = null;

        if ($qrUrl) {
            if (str_starts_with($qrUrl, 'data:image/')) {
                if (preg_match('/data:image\/[a-zA-Z]+;base64,([A-Za-z0-9+\/=\s]+)/', $qrUrl, $matches)) {
                    $binaryData = base64_decode(trim($matches[1]));
                }
            } elseif ($this->isAllowedQrUrl($qrUrl)) {
                try {
                    $client = Http::timeout(12);
                    if (app()->environment('local')) {
                        $client = $client->withoutVerifying();
                    }

                    $response = $client
                        ->withHeaders([
                            'User-Agent' => 'eVoters-QRIS-Fetcher/1.0',
                        ])
                        ->get($qrUrl);

                    if ($response->successful()) {
                        $body = $response->body();
                        if (preg_match('/data:image\/[a-zA-Z]+;base64,([A-Za-z0-9+\/=\s]+)/', $body, $matches)) {
                            $binaryData = base64_decode(trim($matches[1]));
                        } elseif (str_starts_with($body, "\x89PNG") || str_starts_with($body, "\xFF\xD8\xFF")) {
                            $binaryData = $body;
                        }
                    }
                } catch (\Exception $e) {
                    Log::error('Download QRIS error: ' . $e->getMessage());
                }
            }
        }

        if ($binaryData) {
            $safeRef = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $vote->payment_ref);
            return response($binaryData)
                ->header('Content-Type', 'image/png')
                ->header('Content-Length', strlen($binaryData))
                ->header('Content-Disposition', 'attachment; filename="QRIS-eVoters-' . $safeRef . '.png"');
        }

        return redirect()->route('vote.pay', $vote->id);
    }

    /**
     * Confirm mock QRIS payment (strictly disabled in production or when iPaymu is configured).
     */
    public function confirmPayment($id)
    {
        if (!app()->environment('local') || $this->ipaymuService->isConfigured()) {
            abort(403, 'Konfirmasi pembayaran manual dinonaktifkan. Transaksi hanya diproses melalui gateway resmi.');
        }

        $vote = Vote::with(['event', 'candidate.category'])->findOrFail($id);

        if (!$this->ownsVote($vote)) {
            abort(403, 'Anda tidak memiliki akses ke transaksi ini.');
        }

        $redirectUrl = $vote->candidate?->category
            ? route('event.results.category', ['slug' => $vote->event->slug, 'categorySlug' => $vote->candidate->category->slug])
            : route('event.results', $vote->event->slug);

        if ($vote->payment_status === 'completed') {
            return redirect($redirectUrl)->with('success', 'Pembayaran untuk vote ini sudah selesai.');
        }

        $vote->update([
            'payment_status' => 'completed',
            'voted_at' => now(),
        ]);

        session()->put('voted_event_' . $vote->event_id, true);

        return redirect($redirectUrl)->with('success', 'Pembayaran QRIS (mode lokal) berhasil! Suara Anda telah terekam.');
    }

    /**
     * Handle iPaymu Payment Gateway Webhook Notification with strict server-to-server verification.
     */
    public function handleNotification(Request $request)
    {
        try {
            $referenceId = trim((string) (
                $request->input('reference_id')
                ?? $request->input('order.invoice_number')
                ?? ''
            ));
            $trxId = trim((string) (
                $request->input('trx_id')
                ?? $request->input('transaction_id')
                ?? ''
            ));

            Log::info('Payment Webhook Received', [
                'ip' => $request->ip(),
                'reference_id' => $referenceId,
                'trx_id' => $trxId,
                'status' => $request->input('status'),
                'status_code' => $request->input('status_code'),
            ]);

            if ($referenceId === '') {
                return response()->json(['message' => 'Reference number not found in payload.'], 400);
            }

            return DB::transaction(function () use ($request, $referenceId) {
                $vote = Vote::where('payment_ref', $referenceId)->lockForUpdate()->first();

                if (!$vote) {
                    Log::warning('Payment webhook rejected: unknown reference_id', [
                        'ip' => $request->ip(),
                        'reference_id' => $referenceId,
                    ]);
                    return response()->json(['message' => 'Transaction reference not found.'], 404);
                }

                if ($vote->payment_status === 'completed') {
                    return response()->json(['message' => 'Transaction already processed as completed.'], 200);
                }

                // Strictly verify callback directly against iPaymu API (never trust raw POST body)
                $verification = $this->ipaymuService->verifyCallback($request, $vote);

                if (!$verification['verified']) {
                    Log::warning('Payment webhook verification FAILED', [
                        'ip' => $request->ip(),
                        'vote_id' => $vote->id,
                        'reference_id' => $referenceId,
                        'reason' => $verification['reason'],
                    ]);
                    return response()->json(['message' => 'Webhook verification failed.'], 403);
                }

                if ($verification['status'] === 'completed') {
                    $vote->update([
                        'payment_status' => 'completed',
                        'is_locked' => (bool) ($verification['is_locked'] ?? false),
                        'ipaymu_trx_id' => $verification['trx_id'] ?? $vote->ipaymu_trx_id,
                        'ipaymu_fee' => $verification['fee'] !== null ? (float) $verification['fee'] : $vote->ipaymu_fee,
                        'voted_at' => now(),
                    ]);

                    Log::info('Vote marked as completed via verified iPaymu webhook', [
                        'vote_id' => $vote->id,
                        'reference_id' => $referenceId,
                        'amount' => $vote->amount,
                        'ipaymu_fee' => $vote->ipaymu_fee,
                    ]);
                    return response()->json(['message' => 'Notification processed successfully.']);
                }

                if ($verification['status'] === 'failed') {
                    $vote->update([
                        'payment_status' => 'failed',
                        'ipaymu_trx_id' => $verification['trx_id'] ?? $vote->ipaymu_trx_id,
                        'ipaymu_fee' => $verification['fee'] !== null ? (float) $verification['fee'] : $vote->ipaymu_fee,
                    ]);
                    Log::info('Vote marked as failed via verified iPaymu webhook', [
                        'vote_id' => $vote->id,
                        'reference_id' => $referenceId,
                    ]);
                }

                return response()->json(['message' => 'Notification processed.']);
            });
        } catch (\Exception $e) {
            Log::error('Payment Webhook Error: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred while processing the notification.'], 500);
        }
    }
}
