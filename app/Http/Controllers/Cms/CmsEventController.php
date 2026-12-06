<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Vote;
use App\Services\ImageOptimizerService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class CmsEventController extends Controller
{
    public function __construct(protected ImageOptimizerService $imageOptimizer) {}
    /**
     * Display a listing of the events.
     */
    public function index(Request $request)
    {
        $query = Event::withCount(['candidates', 'tokens'])
            ->withSum('votes', 'quantity');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $events = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('cms.events.index', compact('events'));
    }

    /**
     * Show the form for creating a new event.
     */
    public function create()
    {
        return view('cms.events.create');
    }

    /**
     * Store a newly created event in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'voting_type' => 'nullable|in:public_email,token_only',
            'show_results' => 'required|in:always,after_voting,after_closed,secret',
            'price' => 'nullable|integer|min:0',
            'status' => 'required|in:draft,active,paused,closed',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date|after_or_equal:start_time',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $data = $request->except('banner_image');
        $data['voting_type'] = $request->input('voting_type', 'public_email');
        $data['price'] = $request->input('price') ?? 0;
        
        // Generate unique slug
        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $count = 1;
        while (Event::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }
        $data['slug'] = $slug;

        // Process banner upload
        if ($request->hasFile('banner_image')) {
            $data['banner_image'] = $this->imageOptimizer->storeOptimized(
                $request->file('banner_image'),
                'uploads/banners',
                1400,
                82,
                5
            );
        }

        Event::create($data);

        return redirect()->route('cms.events.index')->with('success', 'Event berhasil dibuat.');
    }

    /**
     * Display the specified event (Monitor & Details).
     */
    public function show(Event $event)
    {
        // Load categories and candidates with vote quantities summed
        $relations = [
            'categories' => function ($q) {
                $q->withCount('candidates');
            },
            'candidates' => function ($q) {
                $q->with('category')->withSum('votes', 'quantity');
            },
        ];

        if (auth()->user()?->isAdmin()) {
            $relations[] = 'accounts';
        }

        $event->load($relations);

        $totalVotes = (int) $event->votes()->sum('quantity');
        $totalRevenue = (float) $event->votes()->sum('amount');
        $totalVoters = (int) $event->votes()->count();

        // Dedicated read-only iPaymu-style dashboard for Event Admin accounts
        if (auth()->user()?->isEventAdmin()) {
            $startOfMonth = now()->startOfMonth();
            $revenueThisMonth = (float) $event->votes()->where('voted_at', '>=', $startOfMonth)->sum('amount');
            $votesThisMonth = (int) $event->votes()->where('voted_at', '>=', $startOfMonth)->sum('quantity');

            $since30d = now()->subDays(29)->startOfDay();
            $rawDaily = $event->votes()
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

            $rankedCandidates = $event->candidates
                ->sortByDesc(fn($c) => (int) ($c->votes_sum_quantity ?? 0))
                ->values();

            $transactions = Vote::where('event_id', $event->id)
                ->with(['candidate:id,name,candidate_number,category_id', 'candidate.category:id,name'])
                ->orderByDesc('created_at')
                ->paginate(12, ['*'], 'vote_page');

            return view('cms.events.monitor', compact(
                'event',
                'totalVotes',
                'totalVoters',
                'totalRevenue',
                'revenueThisMonth',
                'votesThisMonth',
                'rankedCandidates',
                'transactions',
                'chart7d',
                'chart30d'
            ));
        }

        $totalTokens = $event->tokens()->count();
        $usedTokens = $event->tokens()->where('is_used', true)->count();

        // Paginate tokens
        $tokens = $event->tokens()->orderBy('created_at', 'desc')->paginate(20, ['*'], 'token_page');

        // Recent vote activity
        $recentVotes = $event->votes()
            ->with('candidate')
            ->orderBy('voted_at', 'desc')
            ->paginate(15, ['*'], 'vote_page');

        return view('cms.events.show', compact('event', 'totalVotes', 'totalTokens', 'usedTokens', 'tokens', 'recentVotes'));
    }

    /**
     * Display in-panel voting results & standings (overall or dedicated per-category page).
     */
    public function results(Request $request, Event $event, ?string $categorySlug = null)
    {
        $categories = $event->categories()->withCount('candidates')->get();

        $targetCategorySlug = $categorySlug ?? $request->query('category');
        $selectedCategory = null;
        if (!empty($targetCategorySlug)) {
            $selectedCategory = $categories->firstWhere('slug', $targetCategorySlug);
            if ($categorySlug !== null && !$selectedCategory) {
                abort(404);
            }
        }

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
        $totalRevenue = (float) $baseVotesQuery()->sum('amount');

        // Daily vote trend (scoped to selected category if any)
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
            ->with(['candidate:id,name,candidate_number,category_id', 'candidate.category:id,name,slug'])
            ->latest('voted_at')
            ->take(20)
            ->get();

        $topVoters = $baseVotesQuery()
            ->selectRaw('COALESCE(NULLIF(voter_name, ""), "Pendukung Anonim") as voter_display_name, candidate_id, SUM(quantity) as total_qty')
            ->groupBy('voter_display_name', 'candidate_id')
            ->orderByDesc('total_qty')
            ->with('candidate:id,name,candidate_number')
            ->take(8)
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

                return [
                    'id' => $cat->id,
                    'name' => $cat->name,
                    'slug' => $cat->slug,
                    'candidates_count' => $cat->candidates_count,
                    'total_votes' => $catTotalVotes,
                    'leader_name' => ($leader && $leaderVotes > 0) ? $leader->name : 'Belum ada suara',
                    'leader_votes' => $leaderVotes,
                    'leader_percent' => $catTotalVotes > 0 ? round(($leaderVotes / $catTotalVotes) * 100, 1) : 0,
                ];
            });
        }

        return view('cms.events.results', compact(
            'event',
            'categories',
            'selectedCategory',
            'candidates',
            'totalVotes',
            'totalVoters',
            'totalRevenue',
            'recentVotes',
            'topVoters',
            'categorySummaries',
            'chart7d',
            'chart30d'
        ));
    }

    /**
     * Gather event voting results & voter records for Excel / PDF export.
     */
    protected function gatherResultsExportData(Request $request, Event $event): array
    {
        $categories = $event->categories()->get();
        $selectedCategory = null;
        if ($request->filled('category')) {
            $selectedCategory = $categories->firstWhere('slug', $request->query('category'));
        }

        $candidatesQuery = $event->candidates()
            ->with('category:id,name,slug')
            ->withSum('votes', 'quantity');

        if ($selectedCategory) {
            $candidatesQuery->where('category_id', $selectedCategory->id);
        }

        $candidates = $candidatesQuery
            ->get()
            ->sortByDesc(fn($c) => (int) ($c->votes_sum_quantity ?? 0))
            ->values();

        $candidateIds = $selectedCategory ? $candidates->pluck('id')->all() : null;

        $baseVotesQuery = fn() => $event->votes()->when(
            $selectedCategory !== null,
            fn($q) => empty($candidateIds) ? $q->whereRaw('1 = 0') : $q->whereIn('candidate_id', $candidateIds)
        );

        $totalVotes = (int) $baseVotesQuery()->sum('quantity');
        $totalVoters = (int) $baseVotesQuery()->count();
        $totalRevenue = (float) $baseVotesQuery()->sum('amount');

        $votes = $baseVotesQuery()
            ->with(['candidate:id,name,candidate_number,category_id', 'candidate.category:id,name'])
            ->orderByDesc('voted_at')
            ->get();

        return compact('event', 'selectedCategory', 'candidates', 'totalVotes', 'totalVoters', 'totalRevenue', 'votes');
    }

    /**
     * Export voting results & voter list as Excel (.xls) file.
     */
    public function exportExcel(Request $request, Event $event)
    {
        $data = $this->gatherResultsExportData($request, $event);
        $catSuffix = $data['selectedCategory'] ? '-' . $data['selectedCategory']->slug : '';
        $filename = 'hasil-voting-' . $event->slug . $catSuffix . '-' . date('Ymd-His') . '.xls';

        $html = view('cms.events.results-excel', $data)->render();

        return response("\xEF\xBB\xBF" . $html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * Show print-ready A4 PDF report for voting results.
     */
    public function printPdf(Request $request, Event $event)
    {
        $data = $this->gatherResultsExportData($request, $event);
        return view('cms.events.results-pdf', $data);
    }

    /**
     * Show the form for editing the specified event.
     */
    public function edit(Event $event)
    {
        return view('cms.events.edit', compact('event'));
    }

    /**
     * Update the specified event in storage.
     */
    public function update(Request $request, Event $event)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'voting_type' => 'nullable|in:public_email,token_only',
            'show_results' => 'required|in:always,after_voting,after_closed,secret',
            'price' => 'nullable|integer|min:0',
            'status' => 'required|in:draft,active,paused,closed',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date|after_or_equal:start_time',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $data = $request->except('banner_image');
        $data['voting_type'] = $request->input('voting_type', $event->voting_type ?? 'public_email');
        $data['price'] = $request->input('price') ?? 0;

        // Regenerate slug if title changes
        if ($request->title !== $event->title) {
            $slug = Str::slug($request->title);
            $originalSlug = $slug;
            $count = 1;
            while (Event::where('slug', $slug)->where('id', '!=', $event->id)->exists()) {
                $slug = $originalSlug . '-' . $count;
                $count++;
            }
            $data['slug'] = $slug;
        }

        // Process banner upload
        if ($request->hasFile('banner_image')) {
            // Delete old file if exists
            if ($event->banner_image && file_exists(public_path($event->banner_image))) {
                @unlink(public_path($event->banner_image));
            }

            $data['banner_image'] = $this->imageOptimizer->storeOptimized(
                $request->file('banner_image'),
                'uploads/banners',
                1400,
                82,
                5
            );
        }

        $event->update($data);

        return redirect()->route('cms.events.show', $event->id)->with('success', 'Event berhasil diperbarui.');
    }

    /**
     * Remove the specified event from storage.
     */
    public function destroy(Event $event)
    {
        // Delete banner image
        if ($event->banner_image && file_exists(public_path($event->banner_image))) {
            @unlink(public_path($event->banner_image));
        }

        // Delete candidates photos
        foreach ($event->candidates as $candidate) {
            if ($candidate->photo && file_exists(public_path($candidate->photo))) {
                @unlink(public_path($candidate->photo));
            }
        }

        $event->delete();

        return redirect()->route('cms.events.index')->with('success', 'Event berhasil dihapus.');
    }
}
