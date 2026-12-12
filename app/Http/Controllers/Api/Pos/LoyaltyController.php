<?php

namespace App\Http\Controllers\Api\Pos;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\SpinSession;
use App\Models\Transaction;
use App\Services\LoyaltyService;
use App\Services\ReceiptPrintService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LoyaltyController extends Controller
{
    /**
     * Validasi kode voucher digital Spin Wheel di Kasir POS Mobile.
     * Endpoint: POST /api/pos/vouchers/validate
     */
    public function validateVoucher(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|max:32',
            'customer_id' => 'nullable|integer|exists:customers,id',
            'subtotal' => 'nullable|numeric|min:0',
            'cart' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'valid' => false,
                'message' => 'Data validasi voucher tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $result = LoyaltyService::validateVoucherCode(
            (string) $request->input('code'),
            (array) $request->input('cart', []),
            (float) $request->input('subtotal', 0),
            $request->filled('customer_id') ? (int) $request->input('customer_id') : null
        );

        if (!$result['valid']) {
            return response()->json([
                'success' => false,
                'valid' => false,
                'message' => $result['message'] ?? 'Voucher tidak valid.',
            ], 422);
        }

        $voucher = $result['voucher'];

        return response()->json([
            'success' => true,
            'valid' => true,
            'message' => $result['message'] ?? 'Voucher valid.',
            'data' => [
                'code' => $voucher->code,
                'title' => $voucher->title,
                'type' => $voucher->type,
                'value' => (float) $voucher->value,
                'discount_amount' => (float) ($result['discount_amount'] ?? 0),
                'product_id' => $voucher->product_id,
                'product_name' => $voucher->product?->name,
                'product_price' => $voucher->product ? (float) $voucher->product->price : null,
                'customer_id' => $voucher->customer_id,
                'owner_name' => $voucher->customer?->name,
                'owner_phone' => $voucher->customer?->phone,
                'expires_at' => $voucher->expires_at?->toIso8601String(),
                'expires_at_formatted' => $voucher->expires_at?->format('d M Y'),
            ],
        ]);
    }

    /**
     * Cek sesi spin 5 menit yang sedang aktif milik member.
     * Endpoint: GET /api/pos/spin-sessions/active/{customerId}
     */
    public function activeSpinSession(int $customerId)
    {
        $customer = Customer::find($customerId);
        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Data member tidak ditemukan.',
            ], 404);
        }

        $session = SpinSession::where('customer_id', $customer->id)
            ->whereNull('revoked_at')
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        $spinCost = LoyaltyService::getSpinCostPoints();

        return response()->json([
            'success' => true,
            'data' => [
                'customer' => [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'phone' => $customer->phone,
                    'points_balance' => (int) $customer->points_balance,
                    'can_spin' => (int) $customer->points_balance >= $spinCost,
                    'spin_cost_points' => $spinCost,
                ],
                'active_session' => $session ? [
                    'id' => $session->id,
                    'code' => $session->code,
                    'expires_at' => $session->expires_at->toIso8601String(),
                    'expires_at_ts' => $session->expires_at->timestamp,
                    'remaining_seconds' => $session->remainingSeconds(),
                    'is_unlocked' => $session->unlocked_at !== null,
                    'spins_count' => (int) $session->spins_count,
                ] : null,
            ],
        ]);
    }

    /**
     * Generate kode 6 digit sesi Spin Wheel (aktif 5 menit, terikat ke member).
     * Endpoint: POST /api/pos/spin-sessions/generate
     */
    public function generateSpinSession(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|integer|exists:customers,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Pilih member yang valid terlebih dahulu.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $customer = Customer::find((int) $request->input('customer_id'));
        $spinCost = LoyaltyService::getSpinCostPoints();

        if ((int) $customer->points_balance < $spinCost) {
            return response()->json([
                'success' => false,
                'message' => "Poin member belum cukup ({$customer->points_balance} / {$spinCost} poin).",
            ], 422);
        }

        $session = LoyaltyService::generateSpinSession(
            $customer,
            $request->user(),
            LoyaltyService::SPIN_SESSION_TTL_MINUTES
        );

        return response()->json([
            'success' => true,
            'message' => 'Kode sesi spin berhasil dibuat (aktif 5 menit).',
            'data' => [
                'id' => $session->id,
                'code' => $session->code,
                'expires_at' => $session->expires_at->toIso8601String(),
                'expires_at_ts' => $session->expires_at->timestamp,
                'remaining_seconds' => $session->remainingSeconds(),
                'customer' => [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'phone' => $customer->phone,
                    'points_balance' => (int) $customer->points_balance,
                ],
            ],
        ], 201);
    }

    /**
     * Batalkan semua sesi spin aktif milik member.
     * Endpoint: POST /api/pos/spin-sessions/revoke
     */
    public function revokeSpinSession(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|integer|exists:customers,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Member tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $customer = Customer::find((int) $request->input('customer_id'));
        $revoked = LoyaltyService::revokeActiveSpinSessions($customer, $request->user());

        return response()->json([
            'success' => true,
            'message' => $revoked > 0 ? 'Sesi spin aktif berhasil dibatalkan.' : 'Tidak ada sesi spin aktif.',
            'data' => [
                'revoked_count' => $revoked,
            ],
        ]);
    }
}
