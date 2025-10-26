<?php

namespace App\Http\Livewire\Inventory\Warehouses;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

use App\models\inventory\warehouse as Warehouse;
use App\models\general\branch as Branch;
use App\User;

class Show extends Component
{
    public ?int $warehouse_id = null;

    public $wh;
    public array $nameArr = ['ar' => '', 'en' => ''];
    public ?string $branchLabel = null;
    public array $managers = [];
    public array $categoryChips = [];
    public array $products = [];
    public array $stats = ['categories' => 0, 'products' => 0, 'managers' => 0];

    protected string $lang = 'ar';

    public function mount($warehouse = null, $id = null): void
    {
        $this->lang = app()->getLocale() ?: 'ar';

        // التعرّف على المستودع
        if ($warehouse instanceof Warehouse) {
            $this->wh = $warehouse;
        } else {
            $wid = $id ?? request()->route('warehouse') ?? request()->route('id');
            $wid = is_object($wid) ? $wid->id : (int) $wid;
            $this->wh = Warehouse::findOrFail($wid);
        }
        $this->warehouse_id = (int) $this->wh->id;

        // الاسم (يطبع كـ Array مهما كان شكله)
        $this->nameArr = $this->asNameArray($this->wh->name);

        // اسم الفرع (محلّي) — آمن لو JSON أو نص
        $this->branchLabel = $this->fetchBranchLabel($this->wh->branch_id);

        // المسئولون
        $mgr = $this->toArray($this->wh->manager_ids);
        $ids = array_values(array_filter($mgr, fn ($v) => is_numeric($v)));
        $this->managers = empty($ids) ? [] : User::query()
            ->select('id','name')
            ->whereIn('id', $ids)
            ->orderBy('name')
            ->get()
            ->map(fn ($u) => ['id' => $u->id, 'name' => $u->name])
            ->values()
            ->all();

        // الأقسام
        $catIds = $this->toArray($this->wh->category_ids);
        if (empty($catIds) && !empty($this->wh->category_id)) {
            $catIds = [(int) $this->wh->category_id];
        }
        $this->categoryChips = $this->fetchCategoryLabels($catIds);
        $this->stats['categories'] = count($this->categoryChips);

        // المنتجات
        $this->products = $this->fetchWarehouseProducts($catIds, $this->wh->product_ids);
        $this->stats['products'] = count($this->products);
        $this->stats['managers'] = count($this->managers);
    }

    public function render()
    {
        return view('livewire.inventory.warehouses.show', [
            'wh'            => $this->wh,
            'nameArr'       => $this->nameArr,
            'branchLabel'   => $this->branchLabel,
            'managers'      => $this->managers,
            'categoryChips' => $this->categoryChips,
            'products'      => $this->products,
            'stats'         => $this->stats,
        ]);
    }

    /* ========== Helpers ========== */

    private function toArray($raw): array
    {
        if (is_array($raw)) return $raw;
        if (is_string($raw) && trim($raw) !== '') {
            $arr = json_decode($raw, true);
            return is_array($arr) ? $arr : [];
        }
        return [];
    }

    /** طبيع "name" إلى ['ar','en'] مع fallback داخلي */
    private function asNameArray($raw): array
    {
        $out = ['ar' => '', 'en' => ''];

        if (is_array($raw)) {
            $out['ar'] = (string)($raw['ar'] ?? '');
            $out['en'] = (string)($raw['en'] ?? '');
        } elseif (is_string($raw)) {
            $trim = trim($raw);
            if ($trim !== '' && ($trim[0] === '{' || $trim[0] === '[')) {
                $arr = json_decode($trim, true);
                if (is_array($arr)) {
                    $out['ar'] = (string)($arr['ar'] ?? '');
                    $out['en'] = (string)($arr['en'] ?? '');
                }
            } else {
                // نص عادي => اعتبره AR
                $out['ar'] = $trim;
            }
        }

        // fallback عرضي (لو واحدة فاضية نملأها بالأخرى)
        if ($out['ar'] === '' && $out['en'] !== '') $out['ar'] = $out['en'];
        if ($out['en'] === '' && $out['ar'] !== '') $out['en'] = $out['ar'];

        return $out;
    }

    /** توطين أي اسم (JSON أو Array أو نص) */
    private function localize($raw, string $lang): string
    {
        if (is_array($raw)) {
            return (string) ($raw[$lang] ?? ($raw['ar'] ?? (reset($raw) ?: '')));
        }
        if (is_string($raw)) {
            $trim = trim($raw);
            if ($trim !== '' && ($trim[0] === '{' || $trim[0] === '[')) {
                $arr = json_decode($trim, true);
                if (is_array($arr)) {
                    return (string) ($arr[$lang] ?? ($arr['ar'] ?? ''));
                }
            }
            return $trim;
        }
        return (string) $raw;
    }

    private function fetchBranchLabel($branchId): ?string
    {
        if (!$branchId) return null;

        // جِب الاسم فقط لتقليل الاستعلام
        $row = Branch::query()->select('name')->where('id', $branchId)->first();
        if (!$row) return null;

        $label = $this->localize($row->name, $this->lang);
        return $label !== '' ? $label : null;
    }

    private function fetchCategoryLabels(array $ids): array
    {
        if (empty($ids)) return [];
        $namePath = '$."'.$this->lang.'"';

        return DB::table('categories')
            ->whereIn('id', $ids)
            ->select(['id', DB::raw("JSON_UNQUOTE(JSON_EXTRACT(name, '{$namePath}')) AS label")])
            ->orderBy('id')
            ->get()
            ->map(fn($r) => ['id'=>$r->id,'label'=>$r->label ?: '—'])
            ->values()
            ->all();
    }

    private function fetchWarehouseProducts(array $categoryIds, $productIdsRaw): array
    {
        $productIds = $this->toArray($productIdsRaw);
        $selectAll  = collect($productIds)->contains('__ALL__');

        if (!$selectAll && empty($productIds)) return [];
        if ($selectAll && empty($categoryIds)) return [];

        $namePath = '$."'.$this->lang.'"';

        $q = DB::table('products as p')
            ->leftJoin('categories as c', 'c.id', '=', 'p.category_id')
            ->select([
                'p.id','p.sku','p.barcode','p.image_path','p.category_id',
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(p.name, '{$namePath}')) AS pname"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(p.description, '{$namePath}')) AS pdesc"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(c.name, '{$namePath}')) AS cat_label"),
            ])
            ->orderByDesc('p.id');

        if ($selectAll) {
            $q->whereIn('p.category_id', $categoryIds);
        } else {
            $q->whereIn('p.id', $productIds);
        }

        return $q->get()
            ->map(fn($r) => [
                'id'          => $r->id,
                'sku'         => $r->sku,
                'barcode'     => $r->barcode,
                'image_url'   => $this->productThumbUrl($r->image_path),
                'name'        => $r->pname ?: '—',
                'description' => $r->pdesc ?: '',
                'category'    => $r->cat_label ?: '—',
            ])->values()->all();
    }

    private function productThumbUrl(?string $path): ?string
    {
        if (!$path) return null;
        return asset('attachments/'.ltrim($path,'/'));
    }
}
