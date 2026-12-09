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

        $completedAmount = (float) (clone $summaryBase)->where('payment_status', 'completed')->sum('amount');
        $completedFee = (float) (clone $summaryBase)->where('payment_status', 'completed')->sum('ipaymu_fee');
        $lockedAmount = (float) (clone $summaryBase)->where('is_locked', true)->sum('amount');
        $lockedFee = (float) (clone $summaryBase)->where('is_locked', true)->sum('ipaymu_fee');

        $summary = [
            'total_trx' => (clone $summaryBase)->count(),
            'completed_trx' => (clone $summaryBase)->where('payment_status', 'completed')->count(),
            'completed_amount' => $completedAmount,
            'completed_fee' => $completedFee,
            'completed_net' => max(0, $completedAmount - $completedFee),
            'completed_votes' => (int) (clone $summaryBase)->where('payment_status', 'completed')->sum('quantity'),
            'locked_trx' => (clone $summaryBase)->where('is_locked', true)->count(),
            'locked_amount' => $lockedAmount,
            'locked_fee' => $lockedFee,
            'locked_net' => max(0, $lockedAmount - $lockedFee),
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
     * Sync Locked, iPaymu Transaction IDs, and iPaymu Fees directly from iPaymu /api/v2/history.
     */
    public function syncIpaymu(IpaymuService $ipaymuService)
    {
        if (!$ipaymuService->isConfigured()) {
            return back()->with('error', 'Kredensial iPaymu (IPAYMU_VA / IPAYMU_API_KEY) belum dikonfigurasi di .env.');
        }

        @set_time_limit(120);

        $lockedRefs = [];
        $trxByRef = [];
        $feeByRef = [];
        $gotAnyPage = false;

        // Pass 1: Fetch ALL Locked transactions via lockStatus=1 (max 20/page per iPaymu API -> 33 locked rows = 2 fast calls)
        for ($page = 1; $page <= 15; $page++) {
            $data = $ipaymuService->getTransactionHistory($page, 20, ['lockStatus' => 1]);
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
                if (isset($row['Fee'])) {
                    $feeByRef[$ref] = (float) $row['Fee'];
                }
                if (!empty($row['IsLocked'])) {
                    $lockedRefs[$ref] = true;
                }
            }

            $totalPages = (int) ($data['Pagination']['total_pages'] ?? $data['Pagination']['total_page'] ?? $page);
            if ($page >= $totalPages) {
                break;
            }
        }

        if (!$gotAnyPage) {
            return back()->with('error', 'Gagal mengambil riwayat transaksi dari API iPaymu. Silakan coba sesaat lagi.');
        }

        // Pass 2: Fetch general history to populate iPaymu Fee & TransactionId.
        // If older completed/pending paid votes still have missing fee (0), backfill across pages once;
        // subsequent syncs only fetch the 2 latest pages (<1s).
        $needsFeeBackfill = Vote::where('amount', '>', 0)
            ->whereIn('payment_status', ['completed', 'pending'])
            ->where(function ($q) {
                $q->whereNull('ipaymu_fee')->orWhere('ipaymu_fee', '<=', 0);
            })
            ->exists();

        $maxGeneralPages = $needsFeeBackfill ? 65 : 2;

        for ($page = 1; $page <= $maxGeneralPages; $page++) {
            $data = $ipaymuService->getTransactionHistory($page, 20);
            if (!$data) {
                break;
            }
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
                if (isset($row['Fee'])) {
                    $feeByRef[$ref] = (float) $row['Fee'];
                }
                if (!empty($row['IsLocked'])) {
                    $lockedRefs[$ref] = true;
                }
            }
            $totalPages = (int) ($data['Pagination']['total_pages'] ?? $data['Pagination']['total_page'] ?? $page);
            if ($page >= $totalPages) {
                break;
            }
        }

        $lockedRefList = array_keys($lockedRefs);

        // Unlock votes that are no longer locked in iPaymu
        if (empty($lockedRefList)) {
            Vote::where('is_locked', true)->update(['is_locked' => false]);
        } else {
            Vote::where('is_locked', true)
                ->whereNotIn('payment_ref', $lockedRefList)
                ->update(['is_locked' => false]);
        }

        // Update matching votes with is_locked, ipaymu_trx_id, and ipaymu_fee in chunks
        $allRefs = array_values(array_unique(array_merge(array_keys($trxByRef), array_keys($feeByRef))));
        $syncedCount = 0;

        foreach (array_chunk($allRefs, 200) as $refChunk) {
            $votes = Vote::whereIn('payment_ref', $refChunk)->get();
            foreach ($votes as $vote) {
                $isLocked = isset($lockedRefs[$vote->payment_ref]);
                $trxId = $trxByRef[$vote->payment_ref] ?? $vote->ipaymu_trx_id;
                $fee = array_key_exists($vote->payment_ref, $feeByRef)
                    ? (float) $feeByRef[$vote->payment_ref]
                    : (float) ($vote->ipaymu_fee ?? 0);

                if (
                    $vote->is_locked !== $isLocked
                    || $vote->ipaymu_trx_id !== $trxId
                    || abs((float) ($vote->ipaymu_fee ?? 0) - $fee) > 0.001
                ) {
                    $vote->update([
                        'is_locked' => $isLocked,
                        'ipaymu_trx_id' => $trxId,
                        'ipaymu_fee' => $fee,
                    ]);
                }
                $syncedCount++;
            }
        }

        $totalLockedInDb = Vote::where('is_locked', true)->count();
        $totalFeeInDb = (float) Vote::where('payment_status', 'completed')->sum('ipaymu_fee');

        return back()->with(
            'success',
            "Sinkronisasi iPaymu selesai! {$totalLockedInDb} transaksi Locked & potongan biaya Rp " . number_format($totalFeeInDb, 0, ',', '.') . " berhasil disinkronkan ({$syncedCount} transaksi diperiksa)."
        );
    }
}
