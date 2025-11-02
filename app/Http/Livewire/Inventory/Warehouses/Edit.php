<?php

namespace App\Http\Livewire\Inventory\Warehouses;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\models\inventory\warehouse as Warehouse;
use App\User; // تأكد من المسار الصحيح لنموذج المستخدم

class Edit extends Component
{
    public int $warehouse_id;

    // الحقول الأساسية
    public array $name = ['ar' => '', 'en' => ''];
    public string $code = '';
    public $branch_id;
    public string $status = 'active';
    public string $warehouse_type = 'main';

    // العنوان
    public $country_id;
    public $governorate_id;
    public $city_id;
    public $area_id;

    // العلاقات
    public array $category_ids = [];
    public array $product_ids = [];

    // المديرين
    public array $managers = [];

    // القوائم
    public $branches = [];
    public $countries = [];
    public $governorates = [];
    public $cities = [];
    public $areas = [];
    public $categories = [];
    public $products = [];
    public $users = [];

    protected string $lang = 'ar';

    protected function rules(): array
    {
        return [
            'name.ar' => ['required', 'string', 'max:255'],
            'name.en' => ['nullable', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:warehouses,code,' . $this->warehouse_id],
            'branch_id' => ['nullable', 'integer', 'exists:branches,id'],
            'status' => ['required', 'in:active,inactive'],
            'warehouse_type' => ['required', 'in:main,sub'],
            'country_id' => ['nullable', 'integer', 'exists:country,id'],
            'governorate_id' => ['nullable', 'integer', 'exists:governorate,id'],
            'city_id' => ['nullable', 'integer', 'exists:city,id'],
            'area_id' => ['nullable', 'integer', 'exists:area,id'],
        ];
    }

    /** ✅ تحميل البيانات عند فتح صفحة التعديل */
    public function mount(int $id): void
    {
        $this->lang = app()->getLocale() ?: 'ar';
        $this->warehouse_id = $id;

        /** @var Warehouse $wh */
        $wh = Warehouse::findOrFail($id);

        // البيانات الأساسية
        $this->name = json_decode($wh->name ?? '{}', true) ?: ['ar' => $wh->name, 'en' => $wh->name];
        $this->code = $wh->code;
        $this->branch_id = $wh->branch_id;
        $this->status = $wh->status ?? 'active';
        $this->warehouse_type = $wh->warehouse_type ?? 'main';
        $this->country_id = $wh->country_id;
        $this->governorate_id = $wh->governorate_id;
        $this->city_id = $wh->city_id;
        $this->area_id = $wh->area_id;

        // تحميل القوائم الثابتة
        $this->branches = $this->mapNames('branches');
        $this->countries = $this->mapNames('country');
        $this->categories = $this->mapNames('categories');

        // تحميل السلاسل التابعة حسب القيم الحالية
        $this->updatedCountryId();
        $this->updatedGovernorateId();
        $this->updatedCityId();

        // تحميل الفئات المحددة والمنتجات
        $this->category_ids = DB::table('warehouse_category')
            ->where('warehouse_id', $id)
            ->pluck('category_id')
            ->toArray();

        $this->product_ids = DB::table('warehouse_product')
            ->where('warehouse_id', $id)
            ->pluck('product_id')
            ->toArray();

        $this->products = $this->loadProducts($this->category_ids);

        // تحميل المستخدمين والمديرين
        $this->users = User::select('id', 'name')->orderBy('name')->get();
        foreach ($this->users as $u) {
            $this->managers[$u->id] = [
                'assigned' => false,
                'is_primary' => false,
                'can_issue' => false,
                'can_receive' => false,
                'can_adjust' => false,
                'can_report' => false,
                'status' => 'active',
                'notes' => '',
            ];
        }

        $managers = DB::table('warehouse_managers')->where('warehouse_id', $id)->get();
        foreach ($managers as $m) {
            $this->managers[$m->user_id] = [
                'assigned' => true,
                'is_primary' => (bool)$m->is_primary,
                'can_issue' => (bool)$m->can_issue,
                'can_receive' => (bool)$m->can_receive,
                'can_adjust' => (bool)$m->can_adjust,
                'can_report' => (bool)$m->can_report,
                'status' => $m->status,
                'notes' => $m->notes,
            ];
        }
    }

    /** ✅ تحميل أسماء القوائم مع دعم JSON */
    private function mapNames(string $table): array
    {
        if (!Schema::hasTable($table)) return [];
        $namePath = '$."' . $this->lang . '"';

        return DB::table($table)
            ->select('id', DB::raw("IF(JSON_VALID(name), JSON_UNQUOTE(JSON_EXTRACT(name, '{$namePath}')), name) AS label"))
            ->orderBy('id')
            ->get()
            ->map(fn($r) => ['id' => $r->id, 'label' => $r->label ?: '—'])
            ->toArray();
    }

    /** ✅ تحميل المنتجات المرتبطة بالفئات */
    private function loadProducts(array $categoryIds = []): array
    {
        if (!Schema::hasTable('products')) return [];
        $namePath = '$."' . $this->lang . '"';

        $q = DB::table('products as p')
            ->leftJoin('categories as c', 'c.id', '=', 'p.category_id')
            ->select([
                'p.id',
                'p.code',
                DB::raw("IF(JSON_VALID(p.name), JSON_UNQUOTE(JSON_EXTRACT(p.name, '{$namePath}')), p.name) AS label"),
                DB::raw("IF(JSON_VALID(c.name), JSON_UNQUOTE(JSON_EXTRACT(c.name, '{$namePath}')), c.name) AS category_label"),
            ]);

        if ($categoryIds && !in_array('__ALL__', $categoryIds)) {
            $q->whereIn('p.category_id', $categoryIds);
        }

        return $q->orderBy('p.id')->get()->map(fn($r) => [
            'id' => $r->id,
            'code' => $r->code,
            'label' => $r->label,
            'category_label' => $r->category_label,
        ])->toArray();
    }

    /** ✅ تحديث السلاسل التابعة */
    public function updatedCountryId(): void
    {
        $this->governorate_id = $this->city_id = $this->area_id = null;
        $this->governorates = $this->country_id
            ? $this->mapNamesFiltered('governorate', 'country_id', $this->country_id)
            : [];
        $this->cities = $this->areas = [];
    }

    public function updatedGovernorateId(): void
    {
        $this->city_id = $this->area_id = null;
        $this->cities = $this->governorate_id
            ? $this->mapNamesFiltered('city', 'governorate_id', $this->governorate_id)
            : [];
        $this->areas = [];
    }

    public function updatedCityId(): void
    {
        $this->area_id = null;
        $this->areas = $this->city_id
            ? $this->mapNamesFiltered('area', 'city_id', $this->city_id)
            : [];
    }

    /** ✅ تحميل قائمة فرعية بفلترة */
    private function mapNamesFiltered(string $table, string $col, $value): array
    {
        if (!Schema::hasTable($table)) return [];
        $namePath = '$."' . $this->lang . '"';

        return DB::table($table)
            ->where($col, $value)
            ->select('id', DB::raw("IF(JSON_VALID(name), JSON_UNQUOTE(JSON_EXTRACT(name, '{$namePath}')), name) AS label"))
            ->orderBy('id')
            ->get()
            ->map(fn($r) => ['id' => $r->id, 'label' => $r->label ?: '—'])
            ->toArray();
    }

    /** ✅ عند تغيير الفئات */
    public function updatedCategoryIds(): void
    {
        if (in_array('__ALL__', $this->category_ids)) {
            $this->category_ids = ['__ALL__'];
            $this->products = $this->loadProducts();
        } else {
            $catIds = array_filter($this->category_ids, 'is_numeric');
            $this->products = $this->loadProducts($catIds);
        }
        $this->product_ids = [];
    }

    /** ✅ عند الحفظ */
    public function save()
    {
        $this->validate();
        DB::beginTransaction();
        try {
            $wh = Warehouse::findOrFail($this->warehouse_id);

            $wh->update([
                'name' => json_encode($this->name, JSON_UNESCAPED_UNICODE),
                'code' => Str::upper($this->code),
                'branch_id' => $this->branch_id,
                'status' => $this->status,
                'warehouse_type' => $this->warehouse_type,
                'country_id' => $this->country_id,
                'governorate_id' => $this->governorate_id,
                'city_id' => $this->city_id,
                'area_id' => $this->area_id,
            ]);

            // تحديث العلاقات
            DB::table('warehouse_category')->where('warehouse_id', $wh->id)->delete();
            foreach ($this->category_ids as $cid) {
                DB::table('warehouse_category')->insert([
                    'warehouse_id' => $wh->id,
                    'category_id' => $cid,
                    'status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('warehouse_product')->where('warehouse_id', $wh->id)->delete();
            foreach ($this->product_ids as $pid) {
                DB::table('warehouse_product')->insert([
                    'warehouse_id' => $wh->id,
                    'product_id' => $pid,
                    'status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('warehouse_managers')->where('warehouse_id', $wh->id)->delete();
            foreach ($this->managers as $uid => $m) {
                if (!data_get($m, 'assigned')) continue;
                DB::table('warehouse_managers')->insert([
                    'warehouse_id' => $wh->id,
                    'user_id' => $uid,
                    'is_primary' => data_get($m, 'is_primary', false),
                    'can_issue' => data_get($m, 'can_issue', false),
                    'can_receive' => data_get($m, 'can_receive', false),
                    'can_adjust' => data_get($m, 'can_adjust', false),
                    'can_report' => data_get($m, 'can_report', false),
                    'status' => data_get($m, 'status', 'active'),
                    'notes' => data_get($m, 'notes', ''),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::commit();
            session()->flash('success', '✅ تم تعديل بيانات المخزن بنجاح.');
            return redirect()->route('inventory.warehouses.index');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Warehouse update failed', ['err' => $e->getMessage()]);
            session()->flash('error', '❌ حدث خطأ أثناء التحديث: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.inventory.warehouses.edit');
    }
}
