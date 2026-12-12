<?php

namespace App\Http\Controllers\Api\Pos;

use App\Http\Controllers\Api\Pos\Concerns\FormatsPosPayloads;
use App\Http\Controllers\Controller;
use App\Models\Addon;
use App\Models\CashierShift;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Services\HppCalculationService;
use App\Services\ReceiptPrintService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ShiftController extends Controller
{
    use FormatsPosPayloads;

    public function currentShift(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated or session expired.',
            ], 401);
        }
        $shift = null;
        if ($request->filled('shift_id')) {
            $shift = CashierShift::where('user_id', $user->id)
                ->where('id', $request->input('shift_id'))
                ->first();
        }
        if (!$shift) {
            $shift = CashierShift::where('user_id', $user->id)
            ->where('status', 'open')
            ->latest()
            ->first();
        }
        if (!$shift) {

            return response()->json([
                'success' => true,
                'has_active_shift' => false,
                'data' => null,
            ]);
        }
        $shift->recalculateTotals();

        return response()->json([
            'success' => true,
            'has_active_shift' => true,
            'data' => $this->formatShiftData($shift),
        ]);
    }

    /**
     * Start Cashier Shift.
     */

    public function startShift(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'starting_cash' => 'required|numeric|min:0',
        ]);
        if ($validator->fails()) {

            return response()->json([
                'success' => false,
                'message' => 'Modal awal tidak boleh kosong atau negatif.',
                'errors' => $validator->errors(),
            ], 422);
        }
        $user = $request->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated or session expired.',
            ], 401);
        }

        // Check if there is already an open shift
        $existingShift = CashierShift::where('user_id', $user->id)
            ->where('status', 'open')
            ->first();
        if ($existingShift) {

            return response()->json([
                'success' => false,
                'message' => 'Anda masih memiliki shift aktif yang belum ditutup.',
                'data' => $this->formatShiftData($existingShift),
            ], 400);
        }
        $startingCash = (float) $request->input('starting_cash');
        $shift = CashierShift::create([
            'user_id' => $user->id,
            'start_time' => ($request->filled('start_time') ? \Carbon\Carbon::parse($request->input('start_time')) : now()),
            'starting_cash' => $startingCash,
            'expected_cash' => $startingCash,
            'cash_sales' => 0,
            'qris_sales' => 0,
            'transfer_sales' => 0,
            'total_sales' => 0,
            'total_transactions' => 0,
            'status' => 'open',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Shift kasir berhasil dibuka dengan modal Rp ' . number_format($startingCash, 0, ',', '.'),
            'data' => $this->formatShiftData($shift),
        ]);
    }

    /**
     * End / Close Cashier Shift.
     */

    public function endShift(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'actual_cash' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:500',
        ]);
        if ($validator->fails()) {

            return response()->json([
                'success' => false,
                'message' => 'Uang fisik riil tidak boleh kosong atau negatif.',
                'errors' => $validator->errors(),
            ], 422);
        }
        $user = $request->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated or session expired.',
            ], 401);
        }
        $shift = null;
        if ($request->filled('shift_id')) {
            $shift = CashierShift::where('user_id', $user->id)
                ->where('id', $request->input('shift_id'))
                ->first();
        }
        if (!$shift) {
            $shift = CashierShift::where('user_id', $user->id)
                ->where('status', 'open')
                ->latest()
                ->first();
        }
        if (!$shift) {

            return response()->json([
                'success' => false,
                'message' => 'Tidak ditemukan shift aktif untuk ditutup.',
            ], 404);
        }

        // GUARD: Cek apakah masih ada Open Bill yang belum selesai pada shift ini
        $pendingBillsCount = Transaction::where('status', 'pending')
            ->where('shift_id', $shift->id)
            ->where(function ($q) {
                $q->whereNull('order_source')
                  ->orWhere('order_source', '!=', 'self_order');
            })
            ->count();
        if ($pendingBillsCount > 0) {

            return response()->json([
                'success' => false,
                'message' => "Tidak dapat menutup shift! Masih ada {$pendingBillsCount} Bill Aktif (Open Bill) pada shift ini yang belum diselesaikan.",
                'pending_count' => $pendingBillsCount,
            ], 400);
        }
        $shift->recalculateTotals();
        $actualCash = (float) $request->input('actual_cash');
        $expectedCash = (float) $shift->expected_cash;
        $difference = $actualCash - $expectedCash;
        $notes = $request->input('notes', '');
        $shift->update([
            'end_time' => ($request->filled('end_time') ? \Carbon\Carbon::parse($request->input('end_time')) : now()),
            'actual_cash' => $actualCash,
            'difference' => $difference,
            'notes' => $notes,
            'status' => 'closed',
        ]);

        // Kirim notifikasi tutup shift ke Telegram (Background Job)
        app(\App\Services\TelegramService::class)->sendShiftClosingNotification($shift);

        return response()->json([
            'success' => true,
            'message' => 'Shift kasir berhasil ditutup.',
            'data' => $this->formatShiftData($shift),
            'receipt_payload' => $this->buildShiftReportReceipt($shift),
        ]);
    }

    /**
     * Checkout Sale Transaction (Dine In / Take Away / Delivery).
     */
}
