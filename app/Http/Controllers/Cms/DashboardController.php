<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Candidate;
use App\Models\Vote;
use App\Models\Token;
use App\Services\IpaymuService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index(IpaymuService $ipaymuService)
    {
        $ipaymuData = null;
        try {
            $ipaymuData = Cache::remember('ipaymu_cms_balance', 30, function () use ($ipaymuService) {
                return $ipaymuService->getBalance();
            });
        } catch (\Exception $e) {
            $ipaymuData = null;
        }

        $startOfMonth = now()->startOfMonth();

        $totalRevenue = (float) Vote::where('payment_status', 'completed')->sum('amount');
        $totalFee = (float) Vote::where('payment_status', 'completed')->sum('ipaymu_fee');

        $stats = [
            'total_events' => Event::count(),
            'active_events' => Event::where('status', 'active')->count(),
            'total_candidates' => Candidate::count(),
            'total_votes' => (int) Vote::where('payment_status', 'completed')->sum('quantity'),
            'votes_this_month' => (int) Vote::where('payment_status', 'completed')->where('voted_at', '>=', $startOfMonth)->sum('quantity'),
            'total_tokens' => Token::count(),
            'used_tokens' => Token::where('is_used', true)->count(),
            'total_revenue' => $totalRevenue,
            'total_fee' => $totalFee,
            'net_revenue' => max(0, $totalRevenue - $totalFee),
            'revenue_this_month' => (float) Vote::where('payment_status', 'completed')->where('voted_at', '>=', $startOfMonth)->sum('amount'),
            'ipaymu_balance' => $ipaymuData['merchant_balance'] ?? null,
            'ipaymu_va' => $ipaymuData['va'] ?? config('services.ipaymu.va', env('IPAYMU_VA', '')),
        ];

        // Build 30-day & 7-day daily vote series for Ringkasan Suara chart
        $since30d = now()->subDays(29)->startOfDay();
        $rawDaily = Vote::where('payment_status', 'completed')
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

        // Recent events
        $recentEvents = Event::orderBy('created_at', 'desc')->take(5)->get();

        // Recent votes/transactions with event & candidate info
        $recentVotes = Vote::with(['event:id,title,slug,price,voting_type', 'candidate:id,name,candidate_number'])
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        return view('cms.dashboard', compact('stats', 'recentEvents', 'recentVotes', 'chart7d', 'chart30d'));
    }
}
