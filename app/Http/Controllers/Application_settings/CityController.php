<?php


namespace App\Http\Controllers\Application_settings;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;
use App\Http\Requests\Storecity;
use App\models\city;
use App\models\country;
use App\models\governorate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class cityController extends Controller
{


  /**
   * Display a listing of the resource.
   *
   * @return Response
   */
  public function index()
  {
    $citys=city::all();
    $governoratees=governorate::all();
    $country=country::all();
    return view('settings.city',compact('citys','governoratees','country'));

  }

  /**
   * Show the form for creating a new resource.
   *
   * @return Response
   */
  public function create()
  {

  }

  /**
   * Store a newly created resource in storage.
   *
   * @return Response
   */
  public function store(Storecity $request)
  {
    if(city::where('name->ar',$request->name_ar)->orwhere('name->en',$request->name_en)->exists())
    {
        return  redirect()->back()->withErrors([trans('city_trans.existes') ]);
    }
    try
    {
        $validated = $request->validated();
        $cityes=new city();
        $cityes->name=['en'=>$request->name_en,'ar'=>$request->name_ar];
        $cityes->country_id=$request->country_id;
        $cityes->governorate_id=$request->governorate_ides;
        $cityes->user_add=(Auth::user()->id);
        $cityes->account_id=(Auth::user()->id_account);
        $cityes->save();
        session()->flash('add');
        return redirect()->route('city.index');

    }catch(\Exception $e)
    {
        return redirect()->back()->withErrors(['error'=>$e->getMessage()]);
    }
  }

  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return Response
   */
  public function show($id)
  {
    $Country=country::select('name_ar','name_en')->get();
    foreach ( $Country as $var ) {
      $Country=new country();
      $Country->name=['en'=>$var['name_en'],'ar'=>$var['name_ar']];
      $Country->user_add=(Auth::user()->id);
      $Country->save();
      echo "\n", $var['name_ar'], "\t\t", $var['name_ar'];
      echo '<br/>';
  }
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return Response
   */
  public function edit($id)
  {

  }

  /**
   * Update the specified resource in storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function update(Storecity $request)
  {
    try
    {
      
    $validated = $request->validated();
    $cityes= city::findorFail($request->id);
    if(isset($request->governorate_ides))
        {    
          $cityes->update([
          $cityes->name=['en'=>$request->name_en,'ar'=>$request->name_ar],
          $cityes->country_id=$request->country_id,
          $cityes->governorate_id=$request->governorate_ides,
          $cityes->user_add=(Auth::user()->id),
            ]);

        }else
        {
          $cityes->update([
            $cityes->name=['en'=>$request->name_en,'ar'=>$request->name_ar],
            $cityes->country_id=$request->country_id,
            $cityes->user_add=(Auth::user()->id),
              ]);
        }
        session()->flash('edit_m');
        return redirect()->route('city.index');

    }
    catch(\Exception $e)
    {
        return redirect()->back()->withErrors(['error'=>$e->getMessage()]);
    }

  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function destroy(Request $request)
  {
    try
    {

      $citys= city::findorFail($request->id)->delete();
      Alert::success( '', trans('city_trans.savesuccess'));
      return redirect()->route('city.index');
    }
    catch(\Exception $e)
    {
        return redirect()->back()->withErrors(['error'=>$e->getMessage()]);
    }
  }


  public function getgovernorate($id)
  {
      $governoratees = governorate::where("country_id", $id)->pluck("name", "id");
      return json_encode($governoratees);
  }



}

?>
