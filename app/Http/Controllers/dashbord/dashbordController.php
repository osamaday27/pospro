<?php

namespace App\Http\Controllers\dashbord;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;
use App\Http\Requests\Storedashbord;
use App\models\dashbord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
 use App\Services\Inventory\StoreBalanceService;
use App\Services\Inventory\UnitConversionService;
class dashbordController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
  

$converter = new UnitConversionService();
$store = new StoreBalanceService($converter);

//✅ إضافة

// $store->addStock([
//     'product_id' => 1,
//     'store_id' => 8,
//     'unit_id' => 44, // الكبيرة
//     'quantity' => 1,
//     'unit_cost' => 500,
//     'batch_no' => 'B2020',
//     'expiry_date' => '2026-12-31',
//     'notes' => 'توريد مباشر من المورد',
// ]);




// ✅ سحب


// $store->withdrawStock([
//     'product_id' => 1,
//     'store_id' => 8,
//     'unit_id' => 48, // الوسطى
//     'quantity' => 1,
//     'notes' => 'صرف لقسم العمليات',
// ]);







// ✅ قراءة الرصيد
$current = $store->getCurrentBalance(2,2);


dd($current);

    }






    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('dashbord.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Storedashbord $request) {}

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        return view('dashbord.reserve');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id) {}

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Storedashbord $request) {}

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy(Request $request) {}
}

?>