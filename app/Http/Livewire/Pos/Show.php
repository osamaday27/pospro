<?php

namespace App\Http\Livewire\Pos;

use Livewire\Component;
use App\models\pos\pos as Pos;
use Illuminate\Support\Str;

class Show extends Component
{
    public Pos $sale;

    public string  $paymentLabel   = '';
    public ?string $currencyName   = null;
    public ?string $currencySymbol = null;
    public ?string $treasuryName   = null;
    public ?int    $treasuryBranch = null;

    protected $listeners = ['deleteConfirmed' => 'deleteSale'];

    public function mount(int $id): void
    {
        // تحميل كل ما نحتاجه للعرض فقط
        $this->sale = Pos::with([
            'lines.product',
            'lines.unit',
            'warehouse',
            'customer',
            'user',
            // العلاقات التالية اختيارية – لو غير موجودة لن تسبب خطأ
            'currency',
            'financeSettings',
        ])->findOrFail($id);

        $this->paymentLabel = $this->mapPaymentMethod($this->sale->payment_method ?? 'cash');

        // قيَم نصية محفوظة مباشرة في الفاتورة (لو موجودة)
        $this->currencyName    = $this->sale->currency_name   ?? null;
        $this->currencySymbol  = $this->sale->currency_symbol ?? null;
        $this->treasuryName    = $this->sale->treasury_name   ?? null;
        $this->treasuryBranch  = $this->sale->treasury_branch_id ?? null;

        // فول-باك من العلاقات عند الحاجة
        if (empty($this->currencyName) || empty($this->currencySymbol)) {
            $cur = $this->sale->currency ?? null;
            if ($cur) {
                $this->currencyName   = $this->currencyName   ?: $this->localize($cur->name ?? '');
                $this->currencySymbol = $this->currencySymbol ?: ($cur->symbol ?? null);
            }
        }

        if (empty($this->treasuryName) || empty($this->treasuryBranch)) {
            $fs = $this->sale->financeSettings ?? ($this->sale->treasury ?? null);
            if ($fs) {
                $this->treasuryName   = $this->treasuryName   ?: $this->localize($fs->name ?? '');
                $this->treasuryBranch = $this->treasuryBranch ?: ($fs->branch_id ?? null);
            }
        }
    }

    public function render()
    {
        return view('livewire.pos.show', [
            'sale'            => $this->sale,
            'paymentLabel'    => $this->paymentLabel,
            'currencyName'    => $this->currencyName,
            'currencySymbol'  => $this->currencySymbol,
            'treasuryName'    => $this->treasuryName,
            'treasuryBranch'  => $this->treasuryBranch,
        ]);
    }

    public function deleteSale(int $id): void
    {
        if ($this->sale->id !== $id) return;

        $this->sale->lines()->delete();
        $this->sale->delete();

        session()->flash('success', __('تم حذف الفاتورة بنجاح'));
        redirect()->route('pos.index');
    }

    /* ================= Helpers (مطابقة لِـ Manage) ================= */

    /** محليّة نص (array JSON أو string عادي) */
    public function localize($raw): string
    {
        if (is_array($raw)) {
            return (string)($raw[app()->getLocale()] ?? ($raw['ar'] ?? (reset($raw) ?: '')));
        }
        if (is_string($raw)) {
            $t = trim($raw);
            if ($t !== '' && (Str::startsWith($t, '{') || Str::startsWith($t, '['))) {
                $arr = json_decode($t, true);
                if (is_array($arr)) {
                    return (string)($arr[app()->getLocale()] ?? ($arr['ar'] ?? $t));
                }
            }
            return $t;
        }
        return (string)$raw;
    }

    /** اسم المنتج بفول-باك للكود/الباركود */
    public function productName($product): string
    {
        if (!$product) return __('pos.product');
        $n = $this->localize($product->name ?? '');
        if (trim($n) !== '') return $n;
        return (string)($product->code ?? $product->barcode ?? __('pos.product'));
    }

    /**
     * إظهار اسم المخزن – تقبل (int ID) أو (Warehouse model) أو null
     * وترجع "المخزن #ID" كفول-باك عند غياب الاسم.
     */
    public function warehouseLabel($warehouse): string
    {
        if (is_null($warehouse)) return '—';

        // لو وصل ID
        if (is_int($warehouse)) {
            $id = $warehouse;
            $name = optional(\App\models\inventory\warehouse::find($id))->name ?? null;
            $label = $this->localize($name);
            return trim($label) !== '' ? $label : ('المخزن #' . $id);
        }

        // لو وصل موديل
        $id    = $warehouse->id ?? null;
        $label = $this->localize($warehouse->name ?? '');
        return trim($label) !== '' ? $label : ('المخزن #' . (string)$id);
    }

    private function mapPaymentMethod(?string $method): string
    {
        $map = [
            'cash'     => __('pos.pm_cash'),
            'card'     => __('pos.pm_card'),
            'instapay' => __('pos.pm_instapay'),
            'wallet'   => __('pos.pm_wallet'),
        ];
        return $map[$method] ?? __('pos.pm_cash');
    }
}
