<?php

namespace App\Http\Livewire\Inventory\Warehouses;

use App\models\inventory\warehouse as Warehouse;
use App\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Livewire\Component; // لو عندك App\Models\User غيّر السطر ده لـ use App\Models\User;

class Edit extends Component
{
    public $warehouse_id;

    // Basic
    public $name = ['ar' => '', 'en' => ''];

    public $code;

    public $branch_id;

    public $status = 'active';

    public $warehouse_type = 'main';

    public $address = '';

    // Address chain
    public $country_id;

    public $governorate_id;

    public $city_id;

    public $area_id;

    // Category / Product
    public $category_ids = []; // ids or ['__ALL__']

    public $product_ids = []; // ids or ['__ALL__']

    // Managers (permissions)
    /** @var array<int,array> */
    public $managers = [];

    // Lists for view
    public $branches = [];

    public $countries = [];

    public $governorates = [];

    public $cities = [];

    public $areas = [];

    public $categories = [];

    public $products = [];

    public $users = [];

    protected string $lang = 'ar';

    protected function rules()
    {
        return [
            'name.ar' => ['required', 'string', 'max:255'],
            'name.en' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:warehouses,code,'.$this->warehouse_id],
            'branch_id' => ['nullable', 'integer', 'exists:branches,id'],
            'status' => ['required', 'in:active,inactive'],
            'warehouse_type' => ['required', 'in:main,sub'],
            'address' => ['nullable', 'string', 'max:2000'],

            'country_id' => ['nullable', 'integer'],
            'governorate_id' => ['nullable', 'integer'],
            'city_id' => ['nullable', 'integer'],
            'area_id' => ['nullable', 'integer'],

            'category_ids' => ['array'],
            'category_ids.*' => ['nullable'],
            'product_ids' => ['array'],
            'product_ids.*' => ['nullable'],

            'managers' => ['array'],
            'managers.*.assigned' => ['boolean'],
            'managers.*.is_primary' => ['boolean'],
            'managers.*.can_issue' => ['boolean'],
            'managers.*.can_receive' => ['boolean'],
            'managers.*.can_adjust' => ['boolean'],
            'managers.*.can_report' => ['boolean'],
            'managers.*.status' => ['nullable', 'in:active,inactive'],
            'managers.*.notes' => ['nullable', 'string'],
        ];
    }

    /** يُرجِع id, name مع دعم JSON داخل عمود name */
    private function mapTransName(string $table, string $nameCol = 'name', ?callable $where = null): Collection
    {
        if (! Schema::hasTable($table)) {
            return collect();
        }
        $namePath = '$."'.$this->lang.'"';
        $q = DB::table($table)->select([
            'id',
            DB::raw("IF(JSON_VALID({$nameCol}), JSON_UNQUOTE(JSON_EXTRACT({$nameCol}, '{$namePath}')), {$nameCol}) AS name"),
        ]);
        if ($where) {
            $q = $where($q);
        }

        return $q->orderBy('id', 'desc')->get()->map(fn ($r) => (object) ['id' => $r->id, 'name' => $r->name ?: '—']);
    }

    /** categories تُرجِع id,label */
    private function mapCategories(): Collection
    {
        if (! Schema::hasTable('categories')) {
            return collect();
        }
        $namePath = '$."'.$this->lang.'"';

        return DB::table('categories')->select([
            'id',
            DB::raw("IF(JSON_VALID(name), JSON_UNQUOTE(JSON_EXTRACT(name, '{$namePath}')), name) AS label"),
        ])->orderBy('id', 'desc')->get()->map(fn ($r) => (object) ['id' => $r->id, 'label' => $r->label ?: '—']);
    }

    private function productsQuery(?array $categoryIds = null): Collection
    {
        if (! Schema::hasTable('products')) {
            return collect();
        }
        $namePath = '$."'.$this->lang.'"';
        $q = DB::table('products as p')
            ->leftJoin('categories as c', 'c.id', '=', 'p.category_id')
            ->select([
                'p.id', 'p.sku', 'p.category_id',
                DB::raw("IF(JSON_VALID(p.name), JSON_UNQUOTE(JSON_EXTRACT(p.name, '{$namePath}')), p.name) AS label"),
                DB::raw("IF(JSON_VALID(c.name), JSON_UNQUOTE(JSON_EXTRACT(c.name, '{$namePath}')), c.name) AS category_label"),
            ]);
        if ($categoryIds && count($categoryIds)) {
            $q->whereIn('p.category_id', $categoryIds);
        }

        return $q->orderBy('p.id', 'desc')->get()->map(fn ($r) => (object) [
            'id' => $r->id, 'label' => $r->label ?: '—', 'sku' => $r->sku, 'category_label' => $r->category_label,
        ]);
    }

    public function mount($id): void
    {
        $this->lang = app()->getLocale() ?: 'ar';
        $this->warehouse_id = (int) $id;

        // ثابتة
        $this->branches = $this->mapTransName('branches');      // لو فرعك JSON بداخل name
        $this->countries = $this->mapTransName('country');
        $this->categories = $this->mapCategories();

        $this->users = User::query()->select('id', 'name', 'email')->orderBy('name')->get();
        foreach ($this->users as $u) {
            $this->managers[(int) $u->id] = [
                'assigned' => false, 'is_primary' => false, 'can_issue' => false, 'can_receive' => false,
                'can_adjust' => false, 'can_report' => false, 'status' => 'active', 'notes' => '',
            ];
        }

        /** @var Warehouse $wh */
        $wh = Warehouse::query()->findOrFail($this->warehouse_id);

        // Basic
        $this->name = is_string($wh->name) ? (json_decode($wh->name, true) ?: ['ar' => $wh->name, 'en' => $wh->name]) : (array) $wh->name;
        $this->code = $wh->code;
        $this->branch_id = $wh->branch_id;
        $this->status = $wh->status;
        $this->warehouse_type = $wh->warehouse_type ?? 'main';
        $this->address = $wh->address ?? '';

        // Address values
        foreach (['country_id', 'governorate_id', 'city_id', 'area_id'] as $col) {
            if (Schema::hasColumn('warehouses', $col)) {
                $this->{$col} = $wh->{$col};
            }
        }

        // Dependent lists
        $this->governorates = $this->country_id
            ? $this->mapTransName('governorate', 'name', fn ($q) => $q->where('country_id', (int) $this->country_id))
            : collect();
        $this->cities = $this->governorate_id
            ? $this->mapTransName('city', 'name', fn ($q) => $q->where('governorate_id', (int) $this->governorate_id))
            : collect();
        $this->areas = $this->city_id
            ? $this->mapTransName('area', 'name', fn ($q) => $q->where('city_id', (int) $this->city_id))
            : collect();

        // Selected categories
        if (Schema::hasColumn('warehouses', 'category_ids') && is_array($wh->category_ids)) {
            $this->category_ids = $wh->category_ids;
        } elseif (Schema::hasTable('warehouse_category')) {
            $this->category_ids = DB::table('warehouse_category')
                ->where('warehouse_id', $this->warehouse_id)
                ->pluck('category_id')
                ->map(fn ($v) => (int) $v)
                ->all();
        } else {
            $this->category_ids = [];
        }

        // Load products
        if ($this->category_ids === ['__ALL__']) {
            $this->products = $this->productsQuery()->values();
        } elseif (! empty($this->category_ids)) {
            $catIds = collect($this->category_ids)->filter(fn ($v) => is_numeric($v))->map(fn ($v) => (int) $v)->all();
            $this->products = $this->productsQuery($catIds)->values();
        } else {
            $this->products = collect();
        }

        // Selected products
        if (Schema::hasColumn('warehouses', 'product_ids') && is_array($wh->product_ids)) {
            $this->product_ids = $wh->product_ids;
        } elseif (Schema::hasTable('warehouse_product')) {
            $this->product_ids = DB::table('warehouse_product')
                ->where('warehouse_id', $this->warehouse_id)
                ->pluck('product_id')
                ->map(fn ($v) => (int) $v)
                ->all();
        } else {
            $this->product_ids = [];
        }

        // Managers
        if (Schema::hasTable('warehouse_managers')) {
            $rows = DB::table('warehouse_managers')->where('warehouse_id', $this->warehouse_id)->get();
            foreach ($rows as $r) {
                $this->managers[(int) $r->user_id] = [
                    'assigned' => true,
                    'is_primary' => (bool) $r->is_primary,
                    'can_issue' => (bool) $r->can_issue,
                    'can_receive' => (bool) $r->can_receive,
                    'can_adjust' => (bool) $r->can_adjust,
                    'can_report' => (bool) $r->can_report,
                    'status' => (string) $r->status,
                    'notes' => (string) ($r->notes ?? ''),
                ];
            }
        }
    }

    /* ===== Address chain ===== */
    public function updatedCountryId(): void
    {
        $cid = (int) ($this->country_id ?: 0);
        $this->governorate_id = $this->city_id = $this->area_id = null;
        $this->governorates = $cid
            ? $this->mapTransName('governorate', 'name', fn ($q) => $q->where('country_id', $cid))
            : collect();
        $this->cities = collect();
        $this->areas = collect();
    }

    public function updatedGovernorateId(): void
    {
        $gid = (int) ($this->governorate_id ?: 0);
        $this->city_id = $this->area_id = null;
        $this->cities = $gid
            ? $this->mapTransName('city', 'name', fn ($q) => $q->where('governorate_id', $gid))
            : collect();
        $this->areas = collect();
    }

    public function updatedCityId(): void
    {
        $cid = (int) ($this->city_id ?: 0);
        $this->area_id = null;
        $this->areas = $cid
            ? $this->mapTransName('area', 'name', fn ($q) => $q->where('city_id', $cid))
            : collect();
    }

    /* ===== Category -> Product chain ===== */
    public function updatedCategoryIds(): void
    {
        $ids = collect($this->category_ids ?? []);
        if ($ids->contains('__ALL__')) {
            $this->category_ids = ['__ALL__'];
            $this->products = $this->productsQuery()->values();
            $this->product_ids = [];

            return;
        }
        $catIds = $ids->filter(fn ($v) => is_numeric($v))->map(fn ($v) => (int) $v)->unique()->values()->all();
        $this->category_ids = $catIds;
        $this->products = ! empty($catIds) ? $this->productsQuery($catIds)->values() : collect();
        $this->product_ids = [];
    }

    public function updatedProductIds(): void
    {
        $ids = collect($this->product_ids ?? []);
        if ($ids->contains('__ALL__')) {
            $this->product_ids = ['__ALL__'];

            return;
        }
        $this->product_ids = $ids->filter(fn ($v) => is_numeric($v))->map(fn ($v) => (int) $v)->unique()->values()->all();
    }

    /* ===== Handlers ===== */

    /** استُدعيت من الـ View (wire:submit.prevent="save") */
    public function save()
    {
        return $this->update();
    }

    public function update()
    {
        $this->validate();

        /** @var Warehouse $wh */
        $wh = Warehouse::findOrFail($this->warehouse_id);

        $data = [
            'name' => $this->name,
            'code' => Str::upper(trim((string) $this->code)),
            'branch_id' => $this->branch_id ?: null,
            'status' => $this->status,
            'warehouse_type' => $this->warehouse_type,
        ];

        // خزّن العنوان فقط إذا العمود موجود
        if (Schema::hasColumn('warehouses', 'address')) {
            $data['address'] = (string) $this->address;
        }

        // الأعمدة الخاصة بسلسلة العنوان إن وُجدت
        foreach (['country_id', 'governorate_id', 'city_id', 'area_id'] as $col) {
            if (Schema::hasColumn('warehouses', $col)) {
                $data[$col] = $this->{$col} ?: null;
            }
        }

        // الحقول JSON إن وُجدت
        if (Schema::hasColumn('warehouses', 'category_ids')) {
            $data['category_ids'] = $this->category_ids;
        }
        if (Schema::hasColumn('warehouses', 'product_ids')) {
            $data['product_ids'] = $this->product_ids;
        }

        DB::beginTransaction();
        try {
            $wh->update($data);

            // re-sync category pivot
            if (Schema::hasTable('warehouse_category')) {
                DB::table('warehouse_category')->where('warehouse_id', $wh->id)->delete();
                $selected = $this->category_ids ?? [];
                $catIds = $selected === ['__ALL__']
                    ? (Schema::hasTable('categories') ? DB::table('categories')->pluck('id')->all() : [])
                    : collect($selected)->filter(fn ($v) => is_numeric($v))->map(fn ($v) => (int) $v)->values()->all();

                if ($catIds) {
                    $rows = [];
                    $ts = now();
                    foreach ($catIds as $cid) {
                        $rows[] = ['warehouse_id' => $wh->id, 'category_id' => $cid, 'status' => 'active', 'created_at' => $ts, 'updated_at' => $ts];
                    }
                    DB::table('warehouse_category')->insert($rows);
                }
            }

            // re-sync product pivot
            if (Schema::hasTable('warehouse_product')) {
                DB::table('warehouse_product')->where('warehouse_id', $wh->id)->delete();

                $prodChoice = $this->product_ids ?? [];
                if ($prodChoice === ['__ALL__']) {
                    if ($this->category_ids === ['__ALL__']) {
                        $prodIds = DB::table('products')->pluck('id')->all();
                    } else {
                        $catIds = collect($this->category_ids)->filter(fn ($v) => is_numeric($v))->map(fn ($v) => (int) $v)->values()->all();
                        $prodIds = DB::table('products')->whereIn('category_id', $catIds ?: [-1])->pluck('id')->all();
                    }
                } else {
                    $prodIds = collect($prodChoice)->filter(fn ($v) => is_numeric($v))->map(fn ($v) => (int) $v)->values()->all();
                }

                if ($prodIds) {
                    $rows = [];
                    $ts = now();
                    foreach ($prodIds as $pid) {
                        $rows[] = ['warehouse_id' => $wh->id, 'product_id' => $pid, 'status' => 'active', 'created_at' => $ts, 'updated_at' => $ts];
                    }
                    DB::table('warehouse_product')->insert($rows);
                }
            }

            // re-sync managers
            if (Schema::hasTable('warehouse_managers')) {
                DB::table('warehouse_managers')->where('warehouse_id', $wh->id)->delete();
                $rows = [];
                $ts = now();
                foreach ($this->managers as $uid => $m) {
                    if (! data_get($m, 'assigned')) {
                        continue;
                    }
                    $rows[] = [
                        'warehouse_id' => $wh->id, 'user_id' => (int) $uid,
                        'is_primary' => (bool) data_get($m, 'is_primary', false),
                        'can_issue' => (bool) data_get($m, 'can_issue', false),
                        'can_receive' => (bool) data_get($m, 'can_receive', false),
                        'can_adjust' => (bool) data_get($m, 'can_adjust', false),
                        'can_report' => (bool) data_get($m, 'can_report', false),
                        'status' => (string) data_get($m, 'status', 'active'),
                        'notes' => (string) data_get($m, 'notes', ''),
                        'created_at' => $ts, 'updated_at' => $ts,
                    ];
                }
                if ($rows) {
                    DB::table('warehouse_managers')->insert($rows);
                }
            }

            DB::commit();
            session()->flash('success', __('pos.msg_updated') ?? 'تم التحديث بنجاح');

            return redirect()->route('inventory.warehouses.index');

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Warehouse Update failed', ['err' => $e->getMessage()]);
            session()->flash('error', 'خطأ أثناء التحديث: '.$e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.inventory.warehouses.edit', [
            'branches' => $this->branches,
            'countries' => $this->countries,
            'governorates' => $this->governorates,
            'cities' => $this->cities,
            'areas' => $this->areas,
            'categories' => $this->categories,
            'products' => $this->products,
            'users' => $this->users,
        ]);
    }
}
