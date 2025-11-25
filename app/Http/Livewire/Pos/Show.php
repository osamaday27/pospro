<?php

namespace App\Http\Livewire\Pos;

use Livewire\Component;
use App\models\pos\pos as Pos;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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
        // تحميل الفاتورة + العلاقات الموجودة فعلاً
        $this->sale = Pos::with([
            'lines.product',
            'lines.unit',
            'warehouse',
            'customer',
            'user',
        ])->findOrFail($id);

        // تسمية طريقة الدفع
        $this->paymentLabel = $this->mapPaymentMethod($this->sale->payment_method ?? null);

        // =====================================================
        //           جلب بيانات العملة والخزينة من الجداول
        // =====================================================

        // 1) قراءة finance_settings إن وجد
        $fs = null;
        if (Schema::hasTable('finance_settings')) {
            $fs = DB::table('finance_settings')->first();
        }

        // ---------- العملة ----------
        $currencyId = null;

        if ($fs) {
            if (Schema::hasColumn('finance_settings', 'default_currency_id')) {
                $currencyId = $fs->default_currency_id;
            } elseif (Schema::hasColumn('finance_settings', 'currency_id')) {
                $currencyId = $fs->currency_id;
            }
        }

        if ($currencyId && Schema::hasTable('currencies')) {
            $cur = DB::table('currencies')->where('id', $currencyId)->first();

            if ($cur) {
                // نحاول نقرأ الاسم حسب اللغة (name / name_ar / name_en)
                $name = null;
                $locale = app()->getLocale();

                if (property_exists($cur, 'name')) {
                    $name = $this->localize($cur->name);
                } elseif ($locale === 'ar' && property_exists($cur, 'name_ar')) {
                    $name = $cur->name_ar;
                } elseif ($locale === 'en' && property_exists($cur, 'name_en')) {
                    $name = $cur->name_en;
                }

                $this->currencyName   = $name ?: (property_exists($cur, 'code') ? $cur->code : null);
                $this->currencySymbol = property_exists($cur, 'symbol') ? $cur->symbol : null;
            }
        }

        // ---------- الخزينة ----------
        // نحاول نقرأ locker/cashbox من finance_settings -> locker_id أو default_locker_id
        $lockerId = null;

        if ($fs) {
            if (Schema::hasColumn('finance_settings', 'default_locker_id')) {
                $lockerId = $fs->default_locker_id;
            } elseif (Schema::hasColumn('finance_settings', 'locker_id')) {
                $lockerId = $fs->locker_id;
            } elseif (Schema::hasColumn('finance_settings', 'default_cashbox_id')) {
                $lockerId = $fs->default_cashbox_id;
            }
        }

        if ($lockerId) {
            $lockerRow = null;

            // نجرب أكثر من جدول محتمل بدون ما نكسر الكود
            if (Schema::hasTable('lockers')) {
                $lockerRow = DB::table('lockers')->where('id', $lockerId)->first();
            } elseif (Schema::hasTable('s_lockers')) {
                $lockerRow = DB::table('s_lockers')->where('id', $lockerId)->first();
            } elseif (Schema::hasTable('cashboxes')) {
                $lockerRow = DB::table('cashboxes')->where('id', $lockerId)->first();
            }

            if ($lockerRow) {
                $lockerName = null;
                if (property_exists($lockerRow, 'name')) {
                    $lockerName = $this->localize($lockerRow->name);
                } elseif (property_exists($lockerRow, 'locker_name')) {
                    $lockerName = $this->localize($lockerRow->locker_name);
                }

                $this->treasuryName = $lockerName ?: ('#' . $lockerId);

                // فرع الخزينة لو موجود
                if (property_exists($lockerRow, 'branch_id')) {
                    $this->treasuryBranch = $lockerRow->branch_id;
                }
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
        if ($this->sale->id !== $id) {
            return;
        }

        $this->sale->lines()->delete();
        $this->sale->delete();

        session()->flash('success', __('pos.msg_sale_deleted') ?? 'تم حذف الفاتورة بنجاح');
        redirect()->route('pos.index');
    }

    /* ================= Helpers ================= */

    /** محليّة نص (array / JSON string / string عادي) */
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
        if (!$product) {
            return __('pos.product');
        }

        $n = $this->localize($product->name ?? '');
        if (trim($n) !== '') {
            return $n;
        }

        return (string)($product->code ?? $product->barcode ?? __('pos.product'));
    }

    /** اسم المخزن (ID أو موديل أو null) */
    public function warehouseLabel($warehouse): string
    {
        if (is_null($warehouse)) {
            return '—';
        }

        if (is_int($warehouse)) {
            $id   = $warehouse;
            $name = optional(\App\models\inventory\warehouse::find($id))->name ?? null;
            $lbl  = $name ? $this->localize($name) : null;

            return $lbl && trim($lbl) !== '' ? $lbl : ('المخزن #' . $id);
        }

        $id   = $warehouse->id ?? null;
        $lbl  = $this->localize($warehouse->name ?? '');

        return trim($lbl) !== '' ? $lbl : ('المخزن #' . (string)$id);
    }

    /** خريطة طرق الدفع */
    private function mapPaymentMethod(?string $method): string
    {
        $map = [
            'cash'     => __('pos.pm_cash')     ?? 'نقدي',
            'card'     => __('pos.pm_card')     ?? 'بطاقة',
            'instapay' => __('pos.pm_instapay') ?? 'إنستاباي',
            'wallet'   => __('pos.pm_wallet')   ?? 'محفظة إلكترونية',
        ];

        return $map[$method] ?? ($map['cash'] ?? 'نقدي');
    }
}
