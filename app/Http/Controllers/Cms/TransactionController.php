<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Vote;
use App\Services\IpaymuService;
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
                  ->orWhere('ipaymu_trx_id', 'like', "%{$search}%")
                  ->orWhere('voter_name', 'like', "%{$search}%")
                  ->orWhere('id', $search)
                  ->orWhereHas('candidate', fn($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status === 'locked') {
                $query->where('is_locked', true);
            } elseif (in_array($status, ['completed', 'pending', 'failed'], true)) {
                $query->where('payment_status', $status);
            }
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

        $summaryBase = Vote::query()
            ->when($request->filled('event_id'), fn($q) => $q->where('event_id', (int) $request->input('event_id')))
            ->when($request->filled('date_from'), fn($q) => $q->whereDate('created_at', '>=', $request->input('date_from')))
            ->when($request->filled('date_to'), fn($q) => $q->whereDate('created_at', '<=', $request->input('date_to')));

        $summary = [
            'total_trx' => (clone $summaryBase)->count(),
            'completed_trx' => (clone $summaryBase)->where('payment_status', 'completed')->count(),
            'completed_amount' => (float) (clone $summaryBase)->where('payment_status', 'completed')->sum('amount'),
            'completed_votes' => (int) (clone $summaryBase)->where('payment_status', 'completed')->sum('quantity'),
            'locked_trx' => (clone $summaryBase)->where('is_locked', true)->count(),
            'locked_amount' => (float) (clone $summaryBase)->where('is_locked', true)->sum('amount'),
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

    /**
     * Sync Locked & iPaymu Transaction IDs directly from iPaymu /api/v2/history.
     */
    public function syncIpaymu(IpaymuService $ipaymuService)
    {
        if (!$ipaymuService->isConfigured()) {
            return back()->with('error', 'Kredensial iPaymu (IPAYMU_VA / IPAYMU_API_KEY) belum dikonfigurasi di .env.');
        }

        $syncedCount = 0;
        $lockedCount = 0;
        $maxPages = 15; // Up to 1.500 latest transactions

        for ($page = 1; $page <= $maxPages; $page++) {
            $data = $ipaymuService->getTransactionHistory($page, 100);
            if (!$data) {
                if ($page === 1) {
                    return back()->with('error', 'Gagal mengambil riwayat transaksi dari API iPaymu. Silakan coba sesaat lagi.');
                }
                break;
            }

            $rows = $data['Transaction'] ?? [];
            if (empty($rows) || !is_array($rows)) {
                break;
            }

            $refs = [];
            $byRef = [];
            foreach ($rows as $row) {
                $ref = trim((string) ($row['ReferenceId'] ?? ''));
                if ($ref === '') {
                    continue;
                }
                $refs[] = $ref;
                $byRef[$ref] = $row;
            }

            if (!empty($refs)) {
                $votes = Vote::whereIn('payment_ref', $refs)->get();
                foreach ($votes as $vote) {
                    $row = $byRef[$vote->payment_ref] ?? null;
                    if (!$row) {
                        continue;
                    }

                    $statusDesc = strtolower((string) ($row['StatusDesc'] ?? ''));
                    $statusCode = (int) ($row['Status'] ?? -99);
                    $isLocked = str_contains($statusDesc, 'lock')
                        || $statusCode === 7
                        || !empty($row['IsLocked']);

                    $trxId = isset($row['TransactionId']) ? (string) $row['TransactionId'] : $vote->ipaymu_trx_id;

                    if ($vote->is_locked !== $isLocked || $vote->ipaymu_trx_id !== $trxId) {
                        $vote->update([
                            'is_locked' => $isLocked,
                            'ipaymu_trx_id' => $trxId,
                        ]);
                    }

                    $syncedCount++;
                    if ($isLocked) {
                        $lockedCount++;
                    }
                }
            }

            $totalPages = (int) ($data['Pagination']['total_page'] ?? $page);
            if ($page >= $totalPages) {
                break;
            }
        }

        return back()->with(
            'success',
            "Sinkronisasi iPaymu selesai: {$syncedCount} transaksi diperiksa, {$lockedCount} transaksi berstatus Locked."
        );
    }
}
