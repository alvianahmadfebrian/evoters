<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Vote;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display paginated list of all votes & QRIS transactions (iPaymu List Transaksi style).
     */
    public function index(Request $request)
    {
        $query = Vote::with([
            'event:id,title,slug,price,voting_type',
            'candidate:id,name,candidate_number,category_id',
            'candidate.category:id,name',
        ]);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('payment_ref', 'like', "%{$search}%")
                  ->orWhere('voter_name', 'like', "%{$search}%")
                  ->orWhere('id', $search)
                  ->orWhereHas('candidate', fn($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status') && in_array($request->input('status'), ['completed', 'pending', 'failed'], true)) {
            $query->where('payment_status', $request->input('status'));
        }

        if ($request->filled('event_id')) {
            $query->where('event_id', (int) $request->input('event_id'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        // Summary metrics scoped by event & date filters (independent of status filter so all 3 status cards stay informative)
        $summaryBase = Vote::query()
            ->when($request->filled('event_id'), fn($q) => $q->where('event_id', (int) $request->input('event_id')))
            ->when($request->filled('date_from'), fn($q) => $q->whereDate('created_at', '>=', $request->input('date_from')))
            ->when($request->filled('date_to'), fn($q) => $q->whereDate('created_at', '<=', $request->input('date_to')));

        $summary = [
            'total_trx' => (clone $summaryBase)->count(),
            'completed_trx' => (clone $summaryBase)->where('payment_status', 'completed')->count(),
            'completed_amount' => (float) (clone $summaryBase)->where('payment_status', 'completed')->sum('amount'),
            'completed_votes' => (int) (clone $summaryBase)->where('payment_status', 'completed')->sum('quantity'),
            'pending_trx' => (clone $summaryBase)->where('payment_status', 'pending')->count(),
            'pending_amount' => (float) (clone $summaryBase)->where('payment_status', 'pending')->sum('amount'),
            'failed_trx' => (clone $summaryBase)->where('payment_status', 'failed')->count(),
        ];

        $perPage = in_array((int) $request->input('per_page'), [15, 25, 50, 100], true)
            ? (int) $request->input('per_page')
            : 20;

        $transactions = $query->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();

        $events = Event::select(['id', 'title'])->orderByDesc('created_at')->get();

        return view('cms.transactions.index', compact('transactions', 'summary', 'events', 'perPage'));
    }
}
