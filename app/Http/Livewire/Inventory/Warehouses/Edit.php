<?php

namespace App\Http\Livewire\Inventory\Warehouses;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Throwable;

use App\models\inventory\warehouse as Warehouse;
use App\models\general\branch as Branch;
use App\User;

class Edit extends Component
{
    public ?int $warehouse_id = null;

    // form fields
    public $name = ['ar' => '', 'en' => ''];
    public $code;
    public $branch_id;
    public $status = 'active';
    public $warehouse_type = 'main';
    public $manager_ids = [];
    public $address = '';

    public $category_ids = [];   // ['__ALL__'] أو [1,2,...]
    public $product_ids  = [];   // ['__ALL__'] أو [10,11,...]

    // lists
    public $branches = [];       // {id,label}
    public $users = [];          // {id,name}
    public $categories = [];     // {id,label}
    public $products = [];       // {id,label,sku,category_label}

    protected string $lang = 'ar';

    protected function rules()
    {
        return [
            'name.ar'           => ['required','string','max:255'],
            'name.en'           => ['required','string','max:255'],
            'code'              => ['required','string','max:50', Rule::unique('warehouses','code')->ignore($this->warehouse_id)],
            'branch_id'         => ['nullable','integer','exists:branches,id'],
            'status'            => ['required','in:active,inactive'],
            'warehouse_type'    => ['required','in:main,sub'],
            'manager_ids'       => ['array'],
            'manager_ids.*'     => ['integer','exists:users,id'],
            'address'           => ['nullable','string','max:2000'],
            'category_ids'      => ['array'],
            'category_ids.*'    => ['nullable'], // نسمح بـ "__ALL__"
            'product_ids'       => ['array'],
            'product_ids.*'     => ['nullable'], // نسمح بـ "__ALL__"
        ];
    }

    private function mapWithLabel($rows, string $lang): Collection
    {
        return collect($rows)->map(function ($row) use ($lang) {
            $name  = data_get($row, 'name');
            $label = is_array($name) ? ($name[$lang] ?? '') : (string) $name;
            $label = trim($label) !== '' ? $label : '—';
            return (object)['id'=>data_get($row,'id'),'label'=>$label];
        });
    }

    private function asNameArray($raw): array
    {
        if (is_array($raw)) return ['ar'=>$raw['ar'] ?? '', 'en'=>$raw['en'] ?? ''];
        if (is_string($raw)) {
            $t = trim($raw);
            if ($t !== '' && ($t[0] === '{' || $t[0] === '[')) {
                $arr = json_decode($t, true);
                if (is_array($arr)) return ['ar'=>$arr['ar'] ?? ($arr['en'] ?? ''), 'en'=>$arr['en'] ?? ''];
            }
            return ['ar'=>$t, 'en'=>''];
        }
        return ['ar'=>'','en'=>''];
    }

    private function arrify($raw): array
    {
        if (is_array($raw)) return array_values($raw);
        if (is_string($raw) && $raw !== '') {
            $arr = json_decode($raw, true);
            if (is_array($arr)) return array_values($arr);
        }
        return [];
    }

    public function mount($id = null): void
    {
        $this->lang = app()->getLocale() ?: 'ar';

        // التقاط id من وسيط/route
        $this->warehouse_id = is_numeric($id)
            ? (int)$id
            : (is_numeric(request()->route('id')) ? (int)request()->route('id') : null);

        if (!$this->warehouse_id) abort(404, 'Warehouse id missing');

        // القوائم
        $this->branches = $this->mapWithLabel(
            Branch::query()->select('id','name')->orderByDesc('id')->get(), $this->lang
        );
        $this->users = User::query()->select('id','name')->orderBy('name')->get();

        $namePath = '$."'.$this->lang.'"';
        $this->categories = DB::table('categories')
            ->select([
                'id',
                DB::raw("IF(JSON_VALID(name), JSON_UNQUOTE(JSON_EXTRACT(name, '{$namePath}')), name) AS label"),
            ])->orderByDesc('id')->get();

        // السجل
        $wh = Warehouse::findOrFail($this->warehouse_id);

        // تعبئة
        $this->name           = $this->asNameArray($wh->name);
        $this->code           = (string)$wh->code;
        $this->branch_id      = $wh->branch_id ?: null;
        $this->status         = (string)($wh->status ?: 'active');
        $this->warehouse_type = (string)($wh->warehouse_type ?: 'main');
        $this->address        = (string)($wh->address ?? '');
        $this->manager_ids    = $this->arrify($wh->manager_ids);

        // الأقسام المختارة
        if (Schema::hasColumn('warehouses', 'category_ids')) {
            $this->category_ids = $this->arrify($wh->category_ids);
        }
        if (empty($this->category_ids) && !empty($wh->category_id)) {
            $this->category_ids = [(int)$wh->category_id]; // توافق خلفي
        }

        // المنتجات المختارة
        $loadedProductIds = $this->arrify($wh->product_ids);
        $this->product_ids = in_array('__ALL__', $loadedProductIds, true) ? ['__ALL__'] : $loadedProductIds;

        // المنتجات المبدئية حسب الأقسام الحالية
        $this->loadProducts();
    }

    /** يتنادى تلقائياً مع أي تغيير لـ category_ids */
    public function updatedCategoryIds($value = null): void
    {
        $ids = collect($this->category_ids ?? []);

        if ($ids->contains('__ALL__')) {
            $this->category_ids = ['__ALL__']; // قفل باقي الاختيارات
        } else {
            $this->category_ids = $ids
                ->filter(fn($v) => is_numeric($v))
                ->unique()
                ->values()
                ->all();
        }

        $this->loadProducts();
        $this->product_ids = []; // تصفير اختيارات المنتجات بعد تغيير الأقسام
    }

    protected function loadProducts(): void
    {
        $namePath = '$."'.$this->lang.'"';

        // كل الأقسام ⇒ كل المنتجات
        if (collect($this->category_ids)->contains('__ALL__')) {
            $this->products = DB::table('products as p')
                ->leftJoin('categories as c','c.id','=','p.category_id')
                ->select([
                    'p.id',
                    DB::raw("IF(JSON_VALID(p.name), JSON_UNQUOTE(JSON_EXTRACT(p.name, '{$namePath}')), p.name) AS label"),
                    'p.sku',
                    'p.category_id',
                    DB::raw("IF(JSON_VALID(c.name), JSON_UNQUOTE(JSON_EXTRACT(c.name, '{$namePath}')), c.name) AS category_label"),
                ])->orderByDesc('p.id')->get();
            return;
        }

        // منتجات الأقسام المحددة فقط
        $catIds = collect($this->category_ids)
            ->filter(fn($v) => is_numeric($v))
            ->map(fn($v) => (int)$v)
            ->values()
            ->all();

        if (empty($catIds)) { $this->products = collect(); return; }

        $this->products = DB::table('products as p')
            ->join('categories as c', 'c.id', '=', 'p.category_id')
            ->whereIn('p.category_id', $catIds)
            ->select([
                'p.id',
                DB::raw("IF(JSON_VALID(p.name), JSON_UNQUOTE(JSON_EXTRACT(p.name, '{$namePath}')), p.name) AS label"),
                'p.sku',
                'p.category_id',
                DB::raw("IF(JSON_VALID(c.name), JSON_UNQUOTE(JSON_EXTRACT(c.name, '{$namePath}')), c.name) AS category_label"),
            ])->orderByDesc('p.id')->get();
    }

    /** يتنادى تلقائياً مع أي تغيير لـ product_ids */
    public function updatedProductIds($value = null): void
    {
        $ids = collect($this->product_ids ?? []);

        if ($ids->contains('__ALL__')) {
            $this->product_ids = ['__ALL__']; // قفل باقي الاختيارات
            return;
        }

        $this->product_ids = $ids
            ->filter(fn($v) => is_numeric($v))
            ->unique()
            ->values()
            ->all();
    }

    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $wh = Warehouse::findOrFail($this->warehouse_id);

                // تنظيف المنتجات
                $selectedProducts = collect($this->product_ids ?? []);
                if ($selectedProducts->isNotEmpty()) {
                    if ($selectedProducts->contains('__ALL__')) {
                        $selectedProducts = collect(['__ALL__']);
                    } else {
                        $valid = collect($this->products ?? [])->pluck('id')->map(fn($v) => (string)$v)->all();
                        $selectedProducts = $selectedProducts->filter(fn($id) => in_array((string)$id, $valid))->values();
                    }
                }

                // تنظيف الأقسام
                $selectedCategories = collect($this->category_ids ?? []);
                if ($selectedCategories->contains('__ALL__')) {
                    $categoryIds = ['__ALL__'];
                    $firstCat    = null;
                } else {
                    $categoryIds = $selectedCategories
                        ->filter(fn($v) => is_numeric($v))
                        ->map(fn($v) => (int)$v)
                        ->values()
                        ->all();
                    $firstCat    = $categoryIds[0] ?? null;
                }

                // بناء البيانات (نراعي وجود عمود category_ids)
                $data = [
                    'name'           => $this->name,
                    'code'           => Str::upper(trim($this->code)),
                    'branch_id'      => $this->branch_id ?: null,
                    'status'         => $this->status,
                    'warehouse_type' => $this->warehouse_type,
                    'manager_ids'    => array_values($this->manager_ids ?: []),
                    'address'        => (string)$this->address,
                    'category_id'    => $firstCat,               // توافق خلفي
                    'product_ids'    => $selectedProducts->all() // JSON عبر $casts
                ];

                if (Schema::hasColumn('warehouses', 'category_ids')) {
                    $data['category_ids'] = $categoryIds;        // JSON عبر $casts
                }

                $wh->update($data);
            });

            session()->flash('success', __('pos.msg_updated'));
            return redirect()->route('inventory.warehouses.index');

        } catch (Throwable $e) {
            session()->flash('error', 'Update failed: '.$e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.inventory.warehouses.edit', [
            'branches'   => $this->branches,
            'users'      => $this->users,
            'categories' => $this->categories,
            'products'   => $this->products,
        ]);
    }
}
