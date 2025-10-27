<?php

namespace App\Http\Livewire\Inventory\Warehouses;

use App\models\general\branch as Branch;
use App\models\inventory\warehouse as Warehouse;
use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Create extends Component
{
    // ====== Model fields ======
    public $name = ['ar' => '', 'en' => ''];

    public $code;

    public $branch_id;

    public $status = 'active';

    public $warehouse_type = 'main';

    // ====== Address ======
    public $country_id;

    public $governorate_id;

    public $city_id;

    public $area_id;

    // ====== Selections ======
    public $category_ids = [];   // ids or ['__ALL__']

    public $product_ids = [];   // ids or ['__ALL__']

    // ====== Managers grid ======
    public $managers = []; // [userId => [...permissions...]]

    // ====== Lists (كلها Arrays لتفادي "Attempt to read property id on array") ======
    public $branches = [];

    public $users = [];

    public $countries = [];

    public $governorates = [];

    public $cities = [];

    public $areas = [];

    public $categories = [];

    public $products = [];

    protected function rules()
    {
        return ['name.ar' => ['required', 'string', 'max:255'],
            'name.en' => ['nullable', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:warehouses,code'],
            'branch_id' => ['nullable', 'integer', 'exists:branches,id'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'warehouse_type' => ['required', Rule::in(['main', 'sub'])],
            'country_id' => ['nullable', 'integer'],
            'governorate_id' => ['nullable', 'integer'],
            'city_id' => ['nullable', 'integer'],
            'area_id' => ['nullable', 'integer'],
            'category_ids' => ['array'],
            'product_ids' => ['array'],
        ];
    }

    public function mount(): void
    {
        $locale = app()->getLocale() ?: 'ar';
        $jsonPath = '$."'.$locale.'"';

        // فروع (Arrays)
        $this->branches = Branch::query()->select('id', 'name')->orderBy('id', 'desc')->get()
            ->map(fn ($r) => [
                'id' => (int) $r->id,
                'label' => $this->labelFromName($r->name, $locale),
            ])->values()->all();

        // المستخدمون (Models، لجدول المدراء)
        $this->users = User::query()->select('id', 'name')->orderBy('name')->get()->values();

        // تهيئة شبكة المدراء
        foreach ($this->users as $u) {
            $uid = (int) $u->id;
            $this->managers[$uid] = [
                'assigned' => false,
                'is_primary' => 0,
                'can_issue' => 0,
                'can_receive' => 0,
                'can_adjust' => 0,
                'can_report' => 0,
                'status' => 'active',
                'notes' => '',
            ];
        }

        // ====== عناوين (labels حسب اللغة، لو name JSON) ======
        $this->countries = DB::table('country')
            ->select('id', DB::raw("IF(JSON_VALID(name), JSON_UNQUOTE(JSON_EXTRACT(name,'{$jsonPath}')), name) AS label"))
            ->orderBy('label')->get()
            ->map(fn ($r) => ['id' => (int) $r->id, 'label' => (string) $r->label])->values()->all();

        $this->governorates = [];
        $this->cities = [];
        $this->areas = [];

        // ====== أقسام ======
        $this->categories = DB::table('categories')
            ->select('id', DB::raw("IF(JSON_VALID(name), JSON_UNQUOTE(JSON_EXTRACT(name,'{$jsonPath}')), name) AS label"))
            ->orderBy('id', 'desc')->get()
            ->map(fn ($r) => ['id' => (int) $r->id, 'label' => (string) $r->label])->values()->all();

        $this->products = [];
    }

    /* ===== Address cascading ===== */
    public function updatedCountryId(): void
    {
        $locale = app()->getLocale() ?: 'ar';
        $jsonPath = '$."'.$locale.'"';

        $this->governorate_id = $this->city_id = $this->area_id = null;

        $this->governorates = $this->country_id
            ? DB::table('governorate')
                ->where('country_id', $this->country_id)
                ->select('id', DB::raw("IF(JSON_VALID(name), JSON_UNQUOTE(JSON_EXTRACT(name,'{$jsonPath}')), name) AS label"))
                ->orderBy('label')->get()
                ->map(fn ($r) => ['id' => (int) $r->id, 'label' => (string) $r->label])->values()->all()
            : [];

        $this->cities = [];
        $this->areas = [];
    }

    public function updatedGovernorateId(): void
    {
        $locale = app()->getLocale() ?: 'ar';
        $jsonPath = '$."'.$locale.'"';

        $this->city_id = $this->area_id = null;

        $this->cities = $this->governorate_id
            ? DB::table('city')
                ->where('governorate_id', $this->governorate_id)
                ->select('id', DB::raw("IF(JSON_VALID(name), JSON_UNQUOTE(JSON_EXTRACT(name,'{$jsonPath}')), name) AS label"))
                ->orderBy('label')->get()
                ->map(fn ($r) => ['id' => (int) $r->id, 'label' => (string) $r->label])->values()->all()
            : [];

        $this->areas = [];
    }

    public function updatedCityId(): void
    {
        $locale = app()->getLocale() ?: 'ar';
        $jsonPath = '$."'.$locale.'"';

        $this->area_id = null;

        $this->areas = $this->city_id
            ? DB::table('area')
                ->where('city_id', $this->city_id)
                ->select('id', DB::raw("IF(JSON_VALID(name), JSON_UNQUOTE(JSON_EXTRACT(name,'{$jsonPath}')), name) AS label"))
                ->orderBy('label')->get()
                ->map(fn ($r) => ['id' => (int) $r->id, 'label' => (string) $r->label])->values()->all()
            : [];
    }

    /* ===== Categories/Products ===== */
    public function updatedCategoryIds(): void
    {
        $ids = collect($this->category_ids ?? []);
        if ($ids->contains('__ALL__')) {
            $this->category_ids = ['__ALL__'];
        } else {
            $this->category_ids = $ids->filter(fn ($v) => is_numeric($v))->unique()->values()->all();
        }
        $this->loadProducts();
        $this->product_ids = [];
    }

    public function updatedProductIds(): void
    {
        $ids = collect($this->product_ids ?? []);
        if ($ids->contains('__ALL__')) {
            $this->product_ids = ['__ALL__'];
        } else {
            $this->product_ids = $ids->filter(fn ($v) => is_numeric($v))->unique()->values()->all();
        }
    }

    protected function loadProducts(): void
    {
        $locale = app()->getLocale() ?: 'ar';
        $jsonPath = '$."'.$locale.'"';

        if (collect($this->category_ids)->contains('__ALL__')) {
            $rows = DB::table('products as p')
                ->leftJoin('categories as c', 'c.id', '=', 'p.category_id')
                ->select([
                    'p.id',
                    DB::raw("IF(JSON_VALID(p.name), JSON_UNQUOTE(JSON_EXTRACT(p.name,'{$jsonPath}')), p.name) AS label"),
                    'p.sku',
                    DB::raw("IF(JSON_VALID(c.name), JSON_UNQUOTE(JSON_EXTRACT(c.name,'{$jsonPath}')), c.name) AS category_label"),
                    'p.image_path',
                ])->orderBy('p.id', 'desc')->get();
        } else {
            $catIds = collect($this->category_ids)->filter(fn ($v) => is_numeric($v))->map(fn ($v) => (int) $v);
            if ($catIds->isEmpty()) {
                $this->products = [];

                return;
            }

            $rows = DB::table('products as p')
                ->join('categories as c', 'c.id', '=', 'p.category_id')
                ->whereIn('p.category_id', $catIds->all())
                ->select([
                    'p.id',
                    DB::raw("IF(JSON_VALID(p.name), JSON_UNQUOTE(JSON_EXTRACT(p.name,'{$jsonPath}')), p.name) AS label"),
                    'p.sku',
                    DB::raw("IF(JSON_VALID(c.name), JSON_UNQUOTE(JSON_EXTRACT(c.name,'{$jsonPath}')), c.name) AS category_label"),
                    'p.image_path',
                ])->orderBy('p.id', 'desc')->get();
        }

        $this->products = $rows->map(fn ($r) => [
            'id' => (int) $r->id,
            'label' => (string) $r->label,
            'sku' => (string) ($r->sku ?? ''),
            'category_label' => (string) ($r->category_label ?? ''),
            'image_path' => (string) ($r->image_path ?? ''),
        ])->values()->all();
    }

    /* ===== Save ===== */
    public function save()
    {
        $this->validate();

        DB::transaction(function () {
            $data = [
                'name' => [
                    'ar' => trim((string) data_get($this->name, 'ar')),
                    'en' => trim((string) data_get($this->name, 'en')),
                ],
                'code' => Str::upper(trim((string) $this->code)),
                'branch_id' => $this->branch_id ?: null,
                'status' => $this->status,
                'warehouse_type' => $this->warehouse_type,
            ];

            // نحفظ الأساسيات (ممكن Model يمنع MassAssignment لبعض الحقول)
            /** @var Warehouse $w */
            $w = Warehouse::create($data);
            $wid = (int) $w->id;

            // نحدّث أعمدة العنوان مباشرة لضمان الحفظ حتى لو الـ fillable مش مضاف
            $addr = [];
            foreach (['country_id', 'governorate_id', 'city_id', 'area_id'] as $col) {
                if (Schema::hasColumn('warehouses', $col)) {
                    $addr[$col] = $this->{$col} ?: null;
                }
            }
            if (! empty($addr)) {
                DB::table('warehouses')->where('id', $wid)->update($addr);
            }

            // ====== Warehouse ↔ Categories ======
            $catIds = $this->finalCategoryIds();
            DB::table('warehouse_category')->where('warehouse_id', $wid)->delete();
            if ($catIds->isNotEmpty()) {
                DB::table('warehouse_category')->insert(
                    $catIds->unique()->values()->map(fn ($cid) => [
                        'warehouse_id' => $wid, 'category_id' => $cid, 'status' => 'active',
                    ])->all()
                );
            }

            // ====== Warehouse ↔ Products ======
            $prodIds = $this->finalProductIds($catIds);
            DB::table('warehouse_product')->where('warehouse_id', $wid)->delete();
            if ($prodIds->isNotEmpty()) {
                DB::table('warehouse_product')->insert(
                    $prodIds->unique()->values()->map(fn ($pid) => [
                        'warehouse_id' => $wid, 'product_id' => $pid, 'status' => 'active',
                    ])->all()
                );
            }

            // ====== Warehouse Managers ======
            $rows = [];
            foreach ($this->managers as $uid => $m) {
                if (! data_get($m, 'assigned')) {
                    continue;
                }
                $rows[] = [
                    'warehouse_id' => $wid,
                    'user_id' => (int) $uid,
                    'is_primary' => (int) (bool) data_get($m, 'is_primary'),
                    'can_issue' => (int) (bool) data_get($m, 'can_issue'),
                    'can_receive' => (int) (bool) data_get($m, 'can_receive'),
                    'can_adjust' => (int) (bool) data_get($m, 'can_adjust'),
                    'can_report' => (int) (bool) data_get($m, 'can_report'),
                    'status' => data_get($m, 'status', 'active'),
                    'notes' => (string) data_get($m, 'notes', ''),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            if ($rows) {
                DB::table('warehouse_managers')->insert($rows);
            }
        });

        session()->flash('success', __('pos.msg_created'));

        return redirect()->route('inventory.warehouses.index');
    }

    public function render()
    {
        return view('livewire.inventory.warehouses.create', [
            'branches' => $this->branches,
            'users' => $this->users,
            'countries' => $this->countries,
            'governorates' => $this->governorates,
            'cities' => $this->cities,
            'areas' => $this->areas,
            'categories' => $this->categories,
            'products' => $this->products,
        ]);
    }

    /* ===== Helpers ===== */
    protected function labelFromName($nameField, string $locale): string
    {
        if (is_array($nameField)) {
            return (string) ($nameField[$locale] ?? reset($nameField) ?? '');
        }
        $arr = json_decode((string) $nameField, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($arr)) {
            return (string) ($arr[$locale] ?? reset($arr) ?? '');
        }

        return (string) $nameField;
    }

    protected function finalCategoryIds()
    {
        if (collect($this->category_ids)->contains('__ALL__')) {
            return DB::table('categories')->pluck('id')->map(fn ($v) => (int) $v);
        }

        return collect($this->category_ids)->filter(fn ($v) => is_numeric($v))->map(fn ($v) => (int) $v);
    }

    protected function finalProductIds($categoryIds)
    {
        if (collect($this->product_ids)->contains('__ALL__')) {
            $q = DB::table('products');
            if ($categoryIds instanceof \Illuminate\Support\Collection && $categoryIds->isNotEmpty()) {
                $q->whereIn('category_id', $categoryIds->all());
            }

            return $q->pluck('id')->map(fn ($v) => (int) $v);
        }

        return collect($this->product_ids)->filter(fn ($v) => is_numeric($v))->map(fn ($v) => (int) $v);
    }
}
