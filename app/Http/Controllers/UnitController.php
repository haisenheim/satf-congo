<?php

namespace App\Http\Controllers;

use App\Models\Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class UnitController extends Controller
{

  private function getSession(){
    $session = Session::where('active',1)->first();
    $now = Carbon::now();
    $sid = '';
    if($session){
        if(Carbon::parse($session->updated_at)->diffInMinutes($now)>4){
            $response = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=token/login&params={"token":"b73b4f82d8c8ef7087c80bf2b094fc2cEFEFC25BDB8E6B15F3F115E203E9D07BA94D191B","fl":15}');
            $sid = $response->json()['eid'];
            Session::updateOrCreate(['active'=>1],['active'=>0]);
            Session::create(['sid'=>$sid]);
        }else{
            Session::updateOrCreate(['active'=>1],['updated_at'=>$now]);
            $sid = $session->sid;
        }
    }else{
        $response = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=token/login&params={"token":"b73b4f82d8c8ef7087c80bf2b094fc2cEFEFC25BDB8E6B15F3F115E203E9D07BA94D191B","fl":15}');
        $sid = $response->json()['eid'];
        Session::create(['sid'=>$sid]);
    }

    return $sid;
  }

  public function getGroups(){

    $sid = $this->getSession();
    $tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=core/search_items&params={"spec":{"itemsType":"avl_unit_group","propName":"sys_name","propValueMask":"*","sortType":"sys_name"},"force":1,"flags":1,"from":0,"to":0}&sid='.$sid);
    $groups = $tables->json();
    return view('Units/Groups/index')->with(compact('groups'));
  }


  public function getUnitsByGroupId(){
      
  }

}
