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
        $lockedRefs = [];
        $trxByRef = [];
        $gotAnyPage = false;

        // Pass 1: Fetch transactions specifically filtered by lockStatus=1 (fast, pulls all Locked rows immediately)
        for ($page = 1; $page <= 10; $page++) {
            $data = $ipaymuService->getTransactionHistory($page, 50, ['lockStatus' => 1]);
            if (!$data) {
                break;
            }
            $gotAnyPage = true;
            $rows = $data['Transaction'] ?? [];
            if (empty($rows) || !is_array($rows)) {
                break;
            }

            foreach ($rows as $row) {
                $ref = trim((string) ($row['ReferenceId'] ?? ''));
                if ($ref === '') {
                    continue;
                }
                if (isset($row['TransactionId'])) {
                    $trxByRef[$ref] = (string) $row['TransactionId'];
                }
                $statusDesc = strtolower((string) ($row['StatusDesc'] ?? ''));
                $isLocked = !empty($row['IsLocked']) || str_contains($statusDesc, 'lock');
                if ($isLocked) {
                    $lockedRefs[$ref] = true;
                }
            }

            $totalPages = (int) ($data['Pagination']['total_page'] ?? $page);
            if ($page >= $totalPages || count($rows) < 50) {
                break;
            }
        }

        // Pass 2: Also scan recent general history (up to 1.000 latest) to populate iPaymu TransactionId & verify IsLocked
        for ($page = 1; $page <= 20; $page++) {
            $data = $ipaymuService->getTransactionHistory($page, 50);
            if (!$data) {
                break;
            }
            $gotAnyPage = true;
            $rows = $data['Transaction'] ?? [];
            if (empty($rows) || !is_array($rows)) {
                break;
            }

            foreach ($rows as $row) {
                $ref = trim((string) ($row['ReferenceId'] ?? ''));
                if ($ref === '') {
                    continue;
                }
                if (isset($row['TransactionId'])) {
                    $trxByRef[$ref] = (string) $row['TransactionId'];
                }
                $statusDesc = strtolower((string) ($row['StatusDesc'] ?? ''));
                if (!empty($row['IsLocked']) || str_contains($statusDesc, 'lock')) {
                    $lockedRefs[$ref] = true;
                }
            }

            $totalPages = (int) ($data['Pagination']['total_page'] ?? $page);
            if ($page >= $totalPages || count($rows) < 50) {
                break;
            }
        }

        if (!$gotAnyPage) {
            return back()->with('error', 'Gagal mengambil riwayat transaksi dari API iPaymu. Silakan coba sesaat lagi.');
        }

        // Update matching votes in DB
        $allRefs = array_keys($trxByRef);
        if (!empty($allRefs)) {
            $votes = Vote::whereIn('payment_ref', $allRefs)->get();
            foreach ($votes as $vote) {
                $isLocked = isset($lockedRefs[$vote->payment_ref]);
                $trxId = $trxByRef[$vote->payment_ref] ?? $vote->ipaymu_trx_id;

                if ($vote->is_locked !== $isLocked || $vote->ipaymu_trx_id !== $trxId) {
                    $vote->update([
                        'is_locked' => $isLocked,
                        'ipaymu_trx_id' => $trxId,
                    ]);
                }
                $syncedCount++;
            }
        }

        $totalLockedInDb = Vote::where('is_locked', true)->count();

        return back()->with(
            'success',
            "Sinkronisasi iPaymu selesai: {$syncedCount} transaksi diperiksa, {$totalLockedInDb} transaksi berstatus Locked."
        );
    }
}
