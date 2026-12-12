<?php

namespace App\Livewire\Settings;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Product;
use App\Models\Setting;
use App\Models\SpinPrize;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.app')]
#[Title('Pengaturan Toko - Cemara Sore')]
class SettingIndex extends Component
{
    use WithFileUploads;

    public $shop_name;
    public $address;
    public $phone;
    public $receipt_footer;
    public $wifi_name;
    public $wifi_password;
    public $auto_print_receipt = true;
    public $auto_print_kitchen = false;

    // Perangkat & Printer 3 Stasiun (Kasir, Barista, Dapur)
    public $printer_cashier_mode = 'browser'; // browser | lan
    public $printer_cashier_ip = '';
    public $printer_cashier_port = 9100;
    public $printer_bar_mode = 'follow_cashier'; // follow_cashier | lan | disabled
    public $printer_bar_ip = '';
    public $printer_bar_port = 9100;
    public $printer_kitchen_mode = 'follow_cashier'; // follow_cashier | lan | disabled
    public $printer_kitchen_ip = '';
    public $printer_kitchen_port = 9100;

    // Logo & Header Struk
    public $shop_logo;
    public $new_logo;
    public $show_logo_receipt = true;

    // Pengaturan Loyalty & Poin
    public $point_enabled = true;
    public $point_spend_per_point = 25000;
    public $point_exchange_rate = 1000;
    public $point_min_redeem = 10;
    public $spin_cost_points = 10;
    public $voucher_expiry_days = 14;

    // Modal Kelola Hadiah Spin Wheel
    public $showPrizeModal = false;
    public $editingPrizeId = null;
    public $prizeName = '';
    public $prizeType = 'discount_nominal';
    public $prizeProductId = '';
    public $prizeValue = 5000;
    public $prizeWeight = 15;
    public $prizeStock = '';
    public $prizeColor = '#102F15';
    public $prizeIsActive = true;

    // Pengaturan Pajak (Tax)
    public $tax_enabled = false;
    public $tax_name = 'PB1';
    public $tax_rate = 10;
    public $tax_mode = 'exclude'; // exclude | include
    public $show_tax_receipt = true;

    public function mount()
    {
        // Ambil data pertama (karena cuma ada 1 pengaturan)
        $setting = Setting::first();

        if ($setting) {
            $this->shop_name = $setting->shop_name;
            $this->address = $setting->address;
            $this->phone = $setting->phone;
            $this->receipt_footer = $setting->receipt_footer;
            $this->wifi_name = $setting->wifi_name;
            $this->wifi_password = $setting->wifi_password;
            $this->auto_print_receipt = (bool) ($setting->auto_print_receipt ?? true);
            $this->auto_print_kitchen = (bool) ($setting->auto_print_kitchen ?? false);
            $this->printer_cashier_mode = $setting->printer_cashier_mode ?: 'browser';
            $this->printer_cashier_ip = $setting->printer_cashier_ip ?? '';
            $this->printer_cashier_port = (int) ($setting->printer_cashier_port ?: 9100);
            $this->printer_bar_mode = $setting->printer_bar_mode ?: 'follow_cashier';
            $this->printer_bar_ip = $setting->printer_bar_ip ?? '';
            $this->printer_bar_port = (int) ($setting->printer_bar_port ?: 9100);
            $this->printer_kitchen_mode = $setting->printer_kitchen_mode ?: 'follow_cashier';
            $this->printer_kitchen_ip = $setting->printer_kitchen_ip ?? '';
            $this->printer_kitchen_port = (int) ($setting->printer_kitchen_port ?: 9100);
            $this->shop_logo = $setting->shop_logo;
            $this->show_logo_receipt = (bool) ($setting->show_logo_receipt ?? true);
            $this->point_enabled = (bool) ($setting->point_enabled ?? true);
            $this->point_spend_per_point = (int) ($setting->point_spend_per_point ?? 25000);
            $this->point_exchange_rate = (int) ($setting->point_exchange_rate ?? 1000);
            $this->point_min_redeem = (int) ($setting->point_min_redeem ?? 10);
            $this->spin_cost_points = (int) ($setting->spin_cost_points ?? 10);
            $this->voucher_expiry_days = (int) ($setting->voucher_expiry_days ?? 14);
            $this->tax_enabled = (bool) ($setting->tax_enabled ?? false);
            $this->tax_name = $setting->tax_name ?: 'PB1';
            $rate = (float) ($setting->tax_rate ?? 10);
            $this->tax_rate = abs($rate - round($rate)) < 0.001 ? (int) round($rate) : $rate;
            $this->tax_mode = ($setting->tax_mode ?? 'exclude') === 'include' ? 'include' : 'exclude';
            $this->show_tax_receipt = (bool) ($setting->show_tax_receipt ?? true);
        }
    }

    public function setTaxRatePreset($rate)
    {
        $this->tax_rate = (float) $rate;
    }

    public function setTaxMode(string $mode)
    {
        if (in_array($mode, ['exclude', 'include'], true)) {
            $this->tax_mode = $mode;
        }
    }

    public function removeLogo()
    {
        $setting = Setting::first();
        if ($setting && $setting->shop_logo) {
            Storage::disk('public')->delete($setting->shop_logo);
            $setting->update(['shop_logo' => null]);
        }

        $this->shop_logo = null;
        $this->new_logo = null;

        session()->flash('success', 'Logo cafe berhasil dihapus.');
    }

    protected $messages = [
        'shop_name.required' => 'Nama cafe wajib diisi',
        'address.required' => 'Alamat cafe wajib diisi',
        'new_logo.image' => 'File yang dipilih harus berupa format gambar (PNG, JPG, JPEG, WebP).',
        'new_logo.max' => 'Ukuran file gambar maksimal 5MB.',
    ];

    public function cancelNewLogo()
    {
        $this->new_logo = null;
        $this->reset('new_logo');
    }

    private function ensureAdmin(): void
    {
        abort_unless(
            auth()->check() && in_array(auth()->user()->role, ['admin', 'owner'], true),
            403,
            'Akses ditolak. Hanya Admin/Owner yang diizinkan mengubah pengaturan.'
        );
    }

    public function update()
    {
        $this->ensureAdmin();

        $this->validate([
            'shop_name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'nullable|string',
            'wifi_name' => 'nullable|string|max:255',
            'wifi_password' => 'nullable|string|max:255',
            'new_logo' => 'nullable|image|max:5120',
            'tax_name' => 'nullable|string|max:50',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'tax_mode' => 'required|in:exclude,include',
        ]);

        // Update data pertama, atau create kalau belum ada
        $setting = Setting::first();
        
        $data = [
            'shop_name' => $this->shop_name,
            'address' => $this->address,
            'phone' => $this->phone,
            'receipt_footer' => $this->receipt_footer,
            'wifi_name' => $this->wifi_name,
            'wifi_password' => $this->wifi_password,
            'auto_print_receipt' => $this->auto_print_receipt,
            'auto_print_kitchen' => $this->auto_print_kitchen,
            'printer_cashier_mode' => in_array($this->printer_cashier_mode, ['browser', 'lan'], true) ? $this->printer_cashier_mode : 'browser',
            'printer_cashier_ip' => trim((string) $this->printer_cashier_ip) ?: null,
            'printer_cashier_port' => max(1, min(65535, (int) ($this->printer_cashier_port ?: 9100))),
            'printer_bar_mode' => in_array($this->printer_bar_mode, ['follow_cashier', 'lan', 'disabled'], true) ? $this->printer_bar_mode : 'follow_cashier',
            'printer_bar_ip' => trim((string) $this->printer_bar_ip) ?: null,
            'printer_bar_port' => max(1, min(65535, (int) ($this->printer_bar_port ?: 9100))),
            'printer_kitchen_mode' => in_array($this->printer_kitchen_mode, ['follow_cashier', 'lan', 'disabled'], true) ? $this->printer_kitchen_mode : 'follow_cashier',
            'printer_kitchen_ip' => trim((string) $this->printer_kitchen_ip) ?: null,
            'printer_kitchen_port' => max(1, min(65535, (int) ($this->printer_kitchen_port ?: 9100))),
            'show_logo_receipt' => (bool) $this->show_logo_receipt,
            'point_enabled' => (bool) $this->point_enabled,
            'point_spend_per_point' => max(0, (int) $this->point_spend_per_point),
            'point_exchange_rate' => max(1, (int) $this->point_exchange_rate),
            'point_min_redeem' => max(1, (int) $this->spin_cost_points),
            'spin_cost_points' => max(1, (int) $this->spin_cost_points),
            'voucher_expiry_days' => max(1, (int) $this->voucher_expiry_days),
            'tax_enabled' => (bool) $this->tax_enabled,
            'tax_name' => trim((string) $this->tax_name) ?: 'PB1',
            'tax_rate' => max(0, min(100, (float) $this->tax_rate)),
            'tax_mode' => $this->tax_mode === 'include' ? 'include' : 'exclude',
            'show_tax_receipt' => (bool) $this->show_tax_receipt,
        ];

        // Handle upload logo baru
        if ($this->new_logo) {
            // Hapus logo lama jika ada
            if ($setting && $setting->shop_logo) {
                Storage::disk('public')->delete($setting->shop_logo);
            }

            $logoPath = $this->new_logo->store('logos', 'public');
            $fullStoredPath = Storage::disk('public')->path($logoPath);
            self::trimAndOptimizeLogo($fullStoredPath);

            $data['shop_logo'] = $logoPath;
            $this->shop_logo = $logoPath;
            $this->new_logo = null;
        } else {
            $data['shop_logo'] = $this->shop_logo;
        }

        $beforeLoyalty = $setting ? [
            'point_enabled' => $setting->point_enabled,
            'point_spend_per_point' => $setting->point_spend_per_point,
            'spin_cost_points' => $setting->spin_cost_points,
            'voucher_expiry_days' => $setting->voucher_expiry_days,
        ] : null;

        if (!$setting) {
            Setting::create($data);
        } else {
            $setting->update($data);
        }

        Log::info('[SECURITY_AUDIT] Loyalty & store settings updated', [
            'user_id' => auth()->id(),
            'ip' => request()->ip(),
            'before_loyalty' => $beforeLoyalty,
            'after_loyalty' => [
                'point_enabled' => $data['point_enabled'],
                'point_spend_per_point' => $data['point_spend_per_point'],
                'spin_cost_points' => $data['spin_cost_points'],
                'voucher_expiry_days' => $data['voucher_expiry_days'],
            ],
        ]);

        session()->flash('success', 'Pengaturan toko, logo & struk berhasil disimpan.');
    }

    /**
     * Potong (auto-trim) area transparan/putih berlebih di sekeliling logo agar tidak ada jarak kosong di struk
     */
    public static function trimAndOptimizeLogo(string $filePath): void
    {
        if (!file_exists($filePath) || !extension_loaded('gd')) {
            return;
        }

        try {
            $content = file_get_contents($filePath);
            if (!$content) return;

            $img = @imagecreatefromstring($content);
            if (!$img) return;

            $w = imagesx($img);
            $h = imagesy($img);
            if ($w <= 0 || $h <= 0) {
                imagedestroy($img);
                return;
            }

            $minX = $w; $minY = $h; $maxX = 0; $maxY = 0;
            $hasContent = false;

            for ($y = 0; $y < $h; $y++) {
                for ($x = 0; $x < $w; $x++) {
                    $rgba = imagecolorat($img, $x, $y);
                    $colors = imagecolorsforindex($img, $rgba);
                    $isTransparent = (isset($colors['alpha']) && $colors['alpha'] > 80);
                    $isWhite = ($colors['red'] > 245 && $colors['green'] > 245 && $colors['blue'] > 245);

                    if (!$isTransparent && !$isWhite) {
                        $hasContent = true;
                        if ($x < $minX) $minX = $x;
                        if ($x > $maxX) $maxX = $x;
                        if ($y < $minY) $minY = $y;
                        if ($y > $maxY) $maxY = $y;
                    }
                }
            }

            if (!$hasContent) {
                imagedestroy($img);
                return;
            }

            // Margin padding kecil (6px) agar tidak terpotong pas di tepi
            $pad = 6;
            $cropX = max(0, $minX - $pad);
            $cropY = max(0, $minY - $pad);
            $cropW = min($w - $cropX, ($maxX - $minX + 1) + ($pad * 2));
            $cropH = min($h - $cropY, ($maxY - $minY + 1) + ($pad * 2));

            $cropped = imagecreatetruecolor($cropW, $cropH);
            imagealphablending($cropped, false);
            imagesavealpha($cropped, true);
            $transparent = imagecolorallocatealpha($cropped, 255, 255, 255, 127);
            imagefilledrectangle($cropped, 0, 0, $cropW, $cropH, $transparent);

            imagecopy($cropped, $img, 0, 0, $cropX, $cropY, $cropW, $cropH);
            imagedestroy($img);

            imagepng($cropped, $filePath);
            imagedestroy($cropped);
        } catch (\Throwable $e) {
            // Ignore error gracefully
        }
    }

    public function testLanPrinter(string $station)
    {
        $this->ensureAdmin();

        $map = [
            'cashier' => ['label' => 'Kasir (Struk Customer)', 'ip' => $this->printer_cashier_ip, 'port' => (int) ($this->printer_cashier_port ?: 9100)],
            'bar' => ['label' => 'Barista (Minuman)', 'ip' => $this->printer_bar_ip, 'port' => (int) ($this->printer_bar_port ?: 9100)],
            'kitchen' => ['label' => 'Dapur (Makanan)', 'ip' => $this->printer_kitchen_ip, 'port' => (int) ($this->printer_kitchen_port ?: 9100)],
        ];

        if (!isset($map[$station])) {
            return;
        }

        $cfg = $map[$station];
        $raw = \App\Services\ReceiptPrintService::buildTestPrintEscPos($cfg['label']);
        $res = \App\Services\ReceiptPrintService::sendRawToLanPrinter((string) $cfg['ip'], $cfg['port'], $raw);

        session()->flash($res['success'] ? 'success' : 'error', $res['message']);
    }

    public function openPrizeModal(?int $id = null)
    {
        $this->resetValidation();
        if ($id) {
            $prize = SpinPrize::find($id);
            if (!$prize) {
                return;
            }
            $this->editingPrizeId = $prize->id;
            $this->prizeName = $prize->name;
            $this->prizeType = $prize->type;
            $this->prizeProductId = $prize->product_id ? (string) $prize->product_id : '';
            $this->prizeValue = (float) $prize->value;
            $this->prizeWeight = (int) $prize->weight;
            $this->prizeStock = $prize->stock !== null ? (string) $prize->stock : '';
            $this->prizeColor = $prize->color ?: '#102F15';
            $this->prizeIsActive = (bool) $prize->is_active;
        } else {
            $palette = ['#102F15', '#D8CBB7', '#194320', '#B89B72', '#24522C', '#8F7048'];
            $count = SpinPrize::count();
            $this->editingPrizeId = null;
            $this->prizeName = '';
            $this->prizeType = 'discount_nominal';
            $this->prizeProductId = '';
            $this->prizeValue = 5000;
            $this->prizeWeight = 15;
            $this->prizeStock = '';
            $this->prizeColor = $palette[$count % count($palette)];
            $this->prizeIsActive = true;
        }

        $this->showPrizeModal = true;
    }

    public function closePrizeModal()
    {
        $this->showPrizeModal = false;
        $this->editingPrizeId = null;
    }

    public function savePrize()
    {
        $this->ensureAdmin();

        $rules = [
            'prizeName' => 'required|string|min:2|max:120',
            'prizeType' => 'required|in:free_product,discount_percent,discount_nominal,merchandise',
            'prizeWeight' => 'required|integer|min:1|max:1000',
            'prizeStock' => 'nullable|integer|min:0|max:100000',
            'prizeColor' => 'required|string|max:20',
        ];

        if ($this->prizeType === 'free_product') {
            $rules['prizeProductId'] = 'required|exists:products,id';
        } elseif ($this->prizeType === 'discount_percent') {
            $rules['prizeValue'] = 'required|numeric|min:1|max:100';
        } elseif ($this->prizeType === 'discount_nominal') {
            $rules['prizeValue'] = 'required|numeric|min:500';
        }

        $this->validate($rules, [
            'prizeName.required' => 'Nama hadiah wajib diisi.',
            'prizeProductId.required' => 'Pilih menu yang digratiskan.',
            'prizeValue.min' => 'Nominal/persen hadiah tidak valid.',
            'prizeWeight.min' => 'Bobot peluang minimal 1.',
            'prizeStock.integer' => 'Kuota stok hadiah harus berupa angka bulat.',
        ]);

        $stockVal = ($this->prizeStock === '' || $this->prizeStock === null)
            ? null
            : max(0, (int) $this->prizeStock);

        $payload = [
            'name' => trim($this->prizeName),
            'type' => $this->prizeType,
            'product_id' => $this->prizeType === 'free_product' ? (int) $this->prizeProductId : null,
            'value' => in_array($this->prizeType, ['discount_percent', 'discount_nominal'], true)
                ? (float) $this->prizeValue
                : 0,
            'weight' => (int) $this->prizeWeight,
            'stock' => $stockVal,
            'color' => $this->prizeColor ?: '#102F15',
            'is_active' => (bool) $this->prizeIsActive,
        ];

        if ($this->editingPrizeId) {
            $before = SpinPrize::find($this->editingPrizeId)?->only(['name', 'type', 'value', 'weight', 'stock', 'is_active']);
            SpinPrize::where('id', $this->editingPrizeId)->update($payload);
            Log::info('[SECURITY_AUDIT] SpinPrize updated', [
                'user_id' => auth()->id(),
                'ip' => request()->ip(),
                'prize_id' => $this->editingPrizeId,
                'before' => $before,
                'after' => $payload,
            ]);
            session()->flash('success', "Hadiah '{$payload['name']}' berhasil diperbarui.");
        } else {
            $payload['sort_order'] = (int) SpinPrize::max('sort_order') + 1;
            $created = SpinPrize::create($payload);
            Log::info('[SECURITY_AUDIT] SpinPrize created', [
                'user_id' => auth()->id(),
                'ip' => request()->ip(),
                'prize_id' => $created->id,
                'after' => $payload,
            ]);
            session()->flash('success', "Hadiah '{$payload['name']}' ditambahkan ke Spin Wheel.");
        }

        $this->closePrizeModal();
    }

    public function togglePrizeActive(int $id)
    {
        $this->ensureAdmin();

        $prize = SpinPrize::find($id);
        if ($prize) {
            $before = (bool) $prize->is_active;
            $prize->update(['is_active' => !$before]);
            Log::info('[SECURITY_AUDIT] SpinPrize toggled', [
                'user_id' => auth()->id(),
                'ip' => request()->ip(),
                'prize_id' => $prize->id,
                'name' => $prize->name,
                'is_active_before' => $before,
                'is_active_after' => !$before,
            ]);
        }
    }

    public function deletePrize(int $id)
    {
        $this->ensureAdmin();

        $prize = SpinPrize::find($id);
        if ($prize) {
            $snapshot = $prize->only(['id', 'name', 'type', 'value', 'weight', 'stock']);
            $name = $prize->name;
            $prize->delete();
            Log::info('[SECURITY_AUDIT] SpinPrize deleted', [
                'user_id' => auth()->id(),
                'ip' => request()->ip(),
                'deleted' => $snapshot,
            ]);
            session()->flash('success', "Hadiah '{$name}' dihapus dari Spin Wheel.");
        }
    }

    public function render()
    {
        $spinPrizes = SpinPrize::with('product:id,name,price')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $totalActiveWeight = (int) $spinPrizes->where('is_active', true)->sum('weight');

        return view('livewire.settings.setting-index', [
            'midtransServerKey' => config('midtrans.server_key'),
            'midtransClientKey' => config('midtrans.client_key'),
            'midtransMerchantId' => config('midtrans.merchant_id'),
            'midtransIsProduction' => config('midtrans.is_production', false),
            'spinPrizes' => $spinPrizes,
            'totalActiveWeight' => $totalActiveWeight,
            'menuProducts' => Product::where('is_active', true)->orderBy('name')->get(['id', 'name', 'price']),
        ]);
    }
}