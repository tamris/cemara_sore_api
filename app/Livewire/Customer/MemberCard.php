<?php

namespace App\Livewire\Customer;

use App\Models\Customer;
use App\Models\Setting;
use App\Models\SpinPrize;
use App\Services\LoyaltyService;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.customer')]
#[Title('Kartu Member & Spin Wheel - Cemara Sore')]
class MemberCard extends Component
{
    public $phone = '';
    public $customer = null;
    public $histories = [];
    public $vouchers = [];
    public $searched = false;
    public $setting = null;
    public $activeTab = 'spin'; // spin | vouchers | history
    public $spinError = '';

    public function mount()
    {
        $this->setting = LoyaltyService::getSetting();
        $phoneParam = request()->query('phone', '');

        if (!empty($phoneParam)) {
            $this->phone = $phoneParam;
            $this->checkPoints();
        }
    }

    public function checkPoints()
    {
        $this->spinError = '';
        $this->validate([
            'phone' => 'required|min:8|max:20',
        ], [
            'phone.required' => 'Silakan masukkan nomor WhatsApp Anda.',
            'phone.min' => 'Nomor WhatsApp minimal 8 digit.',
        ]);

        $this->searched = true;
        $normalized = LoyaltyService::normalizePhone($this->phone);

        $this->customer = Customer::where('phone', $normalized)
            ->orWhere('phone', trim($this->phone))
            ->first();

        $this->refreshCustomerData();
    }

    public function switchAccount()
    {
        $this->customer = null;
        $this->histories = [];
        $this->vouchers = [];
        $this->searched = false;
        $this->spinError = '';
        $this->phone = '';
    }

    public function refreshCustomerData(): void
    {
        if (!$this->customer) {
            $this->histories = [];
            $this->vouchers = [];
            return;
        }

        $this->customer->refresh();

        $this->histories = $this->customer->pointHistories()
            ->with('transaction:id,invoice_number')
            ->latest()
            ->take(15)
            ->get();

        $this->vouchers = $this->customer->vouchers()
            ->with(['product:id,name,price', 'transaction:id,invoice_number'])
            ->orderByRaw("CASE WHEN status = 'active' AND (expires_at IS NULL OR expires_at > ?) THEN 0 WHEN status = 'used' THEN 1 ELSE 2 END", [now()])
            ->latest()
            ->take(20)
            ->get();
    }

    /**
     * Eksekusi Spin Wheel secara atomic di server dan kembalikan payload animasi ke Alpine
     */
    public function spin(): array
    {
        $this->spinError = '';
        if (!$this->customer) {
            return ['success' => false, 'message' => 'Silakan masuk dengan nomor WhatsApp terlebih dahulu.'];
        }

        $result = LoyaltyService::spinWheel($this->customer, $this->setting);

        if (!$result['success']) {
            $this->spinError = $result['message'];
            return ['success' => false, 'message' => $result['message']];
        }

        $this->refreshCustomerData();

        $voucher = $result['voucher'];
        return [
            'success' => true,
            'prizeIndex' => $result['prize_index'],
            'totalSlices' => $result['total_slices'],
            'prizeName' => $result['prize']->name,
            'benefitLabel' => $voucher->benefit_label,
            'voucherCode' => $voucher->code,
            'expiresAt' => $voucher->expires_at ? $voucher->expires_at->format('d M Y') : '-',
            'balanceAfter' => $result['balance_after'],
        ];
    }

    public function render()
    {
        $prizes = SpinPrize::with('product:id,name,price')
            ->where('is_active', true)
            ->where('weight', '>', 0)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $spinCost = LoyaltyService::getSpinCostPoints($this->setting);
        $minSpend = max(0, (int) ($this->setting->point_spend_per_point ?? 25000));
        $activeVoucherCount = collect($this->vouchers)->filter(fn ($v) => $v->isRedeemable())->count();

        return view('livewire.customer.member-card', [
            'prizes' => $prizes,
            'spinCost' => $spinCost,
            'minSpend' => $minSpend,
            'activeVoucherCount' => $activeVoucherCount,
        ]);
    }
}
