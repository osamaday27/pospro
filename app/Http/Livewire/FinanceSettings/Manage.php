<?php

namespace App\Http\Livewire\FinanceSettings;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\models\finance\finance_settings as Settings;
use App\models\finance\finance_settings_user_limit as UserLimit;
use App\User;
// 👇 عدّل المسار حسب مشروعك إن لزم
use App\models\currencies\currencies as Currency;

class Manage extends Component
{
    public $settings_id;

    // أساسية / مترجمة
    public $name = ['ar' => '', 'en' => ''];
    public $notes = ['ar' => '', 'en' => ''];

    // إعدادات الخزينة
    public $cashbox_type = 'sub'; // main | sub
    public $currency_id;

    // مفاتيح التحكم
    public $is_available = true;
    public $allow_negative_stock = false;

    // سياسات الارتجاع
    public $return_window_days = 14;
    public $require_return_approval = false;
    public $approval_over_amount; // nullable

    // ترقيم الارتجاع
    public $receipt_prefix = 'RET';
    public $next_return_number = 1;

    // حدود المستخدمين (صفوف ديناميكية)
    public $userLimits = [];

    // مصادر الدروب-داون
    public $users = [];
    public $currencies = []; // [{id, code, symbol, label}]

    protected $rules = [
        'name.ar' => 'required|string|min:2|max:255',
        'name.en' => 'required|string|min:2|max:255',

        'cashbox_type' => 'required|in:main,sub',
        // ملاحظة: عدّل اسم الجدول في exists:currencies,id لو كان عندك اسم مختلف (currency/fin_s_currency ...)
        'currency_id'  => 'nullable|integer|exists:currencies,id',

        'is_available'         => 'boolean',
        'allow_negative_stock' => 'boolean',

        'return_window_days'      => 'required|integer|min:0|max:365',
        'require_return_approval' => 'boolean',
        'approval_over_amount'    => 'nullable|numeric|min:0',

        'receipt_prefix'     => 'required|string|min:1|max:12',
        'next_return_number' => 'required|integer|min:1',

        'notes.ar' => 'nullable|string|max:1000',
        'notes.en' => 'nullable|string|max:1000',

        'userLimits.*.user_id'            => 'nullable|integer|exists:users,id',
        'userLimits.*.daily_count_limit'  => 'nullable|integer|min:0',
        'userLimits.*.daily_amount_limit' => 'nullable|numeric|min:0',
        'userLimits.*.require_supervisor' => 'boolean',
        'userLimits.*.active'             => 'boolean',
    ];

    protected $messages = [
        'name.ar.required' => 'الاسم بالعربية مطلوب.',
        'name.en.required' => 'الاسم بالإنجليزية مطلوب.',

        'cashbox_type.required' => 'نوع الخزينة مطلوب.',
        'cashbox_type.in'       => 'نوع الخزينة يجب أن يكون رئيسية أو فرعية.',

        'return_window_days.required' => 'مهلة الارتجاع مطلوبة.',
        'receipt_prefix.required'     => 'بادئة ترقيم الارتجاع مطلوبة.',
        'next_return_number.required' => 'أول رقم تسلسلي للارتجاع مطلوب.',

        'userLimits.*.user_id.exists' => 'المستخدم غير موجود.',
    ];

    public function mount($id = null)
    {
        // المستخدمون للدروب-داون
        $this->users = User::orderBy('name')->get(['id', 'name']);

        // العملات للدروب-داون
        $locale = app()->getLocale();
        $this->currencies = Currency::query()
            ->select(['id', 'code', 'symbol', 'name'])
            ->orderBy('code')
            ->get()
            ->map(function ($c) use ($locale) {
                // دعم الاسم إن كان JSON مترجم أو نص عادي
                $name = is_array($c->name)
                    ? ($c->name[$locale] ?? reset($c->name) ?? '')
                    : ($c->name ?? '');
                $label = trim(
                    ($c->code ? $c->code.' - ' : '') .
                    $name .
                    ($c->symbol ? ' ('.$c->symbol.')' : '')
                );
                return [
                    'id'     => $c->id,
                    'code'   => $c->code,
                    'symbol' => $c->symbol,
                    'label'  => $label,
                ];
            })
            ->toArray();

        if ($id) {
            $this->settings_id = $id;

            $row = Settings::with('userLimits')->findOrFail($id);

            // مترجمات
            $this->name  = $row->getTranslations('name');
            $this->notes = $row->getTranslations('notes') ?: $this->notes;

            // إعدادات
            $this->cashbox_type         = $row->cashbox_type ?? 'sub';
            $this->currency_id          = $row->currency_id;
            $this->is_available         = (bool) $row->is_available;
            $this->allow_negative_stock = (bool) $row->allow_negative_stock;

            // ارتجاع
            $this->return_window_days      = (int) $row->return_window_days;
            $this->require_return_approval = (bool) $row->require_return_approval;
            $this->approval_over_amount    = $row->approval_over_amount;

            // ترقيم
            $this->receipt_prefix     = $row->receipt_prefix;
            $this->next_return_number = (int) $row->next_return_number;

            // حدود المستخدمين
            $this->userLimits = $row->userLimits->map(function ($u) {
                return [
                    'id'                   => $u->id,
                    'user_id'              => $u->user_id,
                    'daily_count_limit'    => $u->daily_count_limit,
                    'daily_amount_limit'   => $u->daily_amount_limit,
                    'require_supervisor'   => (bool) $u->require_supervisor,
                    'active'               => (bool) $u->active,
                ];
            })->toArray();
        }
    }

    /** معاينة مختصرة لعرضها داخل الـ preview-chip */
    public function getCurrencyPreviewProperty(): string
    {
        if (!$this->currency_id) {
            return '—';
        }
        $row = collect($this->currencies)->firstWhere('id', (int) $this->currency_id);
        if (!$row) {
            return '—';
        }
        $suffix = $row['symbol'] ? ' ('.$row['symbol'].')' : '';
        return ($row['code'] ?? '') . $suffix;
    }

    public function addUserLimit()
    {
        $this->userLimits[] = [
            'user_id'            => null,
            'daily_count_limit'  => null,
            'daily_amount_limit' => null,
            'require_supervisor' => false,
            'active'             => true,
        ];
    }

    public function removeUserLimit($index)
    {
        unset($this->userLimits[$index]);
        $this->userLimits = array_values($this->userLimits);
    }

    public function save()
    {
        return \Illuminate\Support\Facades\DB::transaction(function () {
            $this->validate();

            $payload = [
                'name'                   => $this->name,
                'cashbox_type'           => $this->cashbox_type,
                'currency_id'            => $this->currency_id,
                'is_available'           => (bool) $this->is_available,
                'allow_negative_stock'   => (bool) $this->allow_negative_stock,
                'return_window_days'     => (int) $this->return_window_days,
                'require_return_approval'=> (bool) $this->require_return_approval,
                'approval_over_amount'   => $this->approval_over_amount,
                'receipt_prefix'         => $this->receipt_prefix,
                'next_return_number'     => (int) $this->next_return_number,
                'notes'                  => $this->notes,
                'updated_by'             => Auth::id(),
            ];

            if ($this->settings_id) {
                $row = Settings::findOrFail($this->settings_id);
                $row->update($payload);
            } else {
                $payload['created_by'] = Auth::id();
                $row = Settings::create($payload);
                $this->settings_id = $row->id;
            }

            // مزامنة حدود المستخدمين
            $existing = UserLimit::where('finance_settings_id', $this->settings_id)->get()->keyBy('id');

            foreach ($this->userLimits as $item) {
                $isBlank = empty($item['user_id'])
                    && empty($item['daily_count_limit'])
                    && empty($item['daily_amount_limit']);

                if ($isBlank) {
                    if (!empty($item['id']) && $existing->has($item['id'])) {
                        $existing[$item['id']]->delete();
                        $existing->forget($item['id']);
                    }
                    continue;
                }

                if (!empty($item['id']) && $existing->has($item['id'])) {
                    $existing[$item['id']]->update([
                        'user_id'             => $item['user_id'],
                        'daily_count_limit'   => $item['daily_count_limit'],
                        'daily_amount_limit'  => $item['daily_amount_limit'],
                        'require_supervisor'  => (bool) ($item['require_supervisor'] ?? false),
                        'active'              => (bool) ($item['active'] ?? true),
                    ]);
                    $existing->forget($item['id']);
                } else {
                    UserLimit::create([
                        'finance_settings_id' => $this->settings_id,
                        'user_id'             => $item['user_id'],
                        'daily_count_limit'   => $item['daily_count_limit'],
                        'daily_amount_limit'  => $item['daily_amount_limit'],
                        'require_supervisor'  => (bool) ($item['require_supervisor'] ?? false),
                        'active'              => (bool) ($item['active'] ?? true),
                    ]);
                }
            }

            foreach ($existing as $left) {
                $left->delete();
            }

            session()->flash('success', __('pos.msg_saved_finset'));
            return redirect()->route('finance_settings.index');
        });
    }

    public function render()
    {
        return view('livewire.finance-settings.manage', [
            'users'      => $this->users,
            'currencies' => $this->currencies,
        ]);
    }
}
