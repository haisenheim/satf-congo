<?php

use App\Exports\Regal\GlobalExport;
use App\Exports\Regal\ZoneExport;
use App\Exports\Sporafric\UnitConsoByWeekExport;
use App\Helpers\WialonService;
use App\Models\Session;
use Illuminate\Support\Facades\Route;
use Carbon\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//Route::get('/login','UserController@login')->name('login');

use Illuminate\Support\Facades\Http;


function timeToSeconds($string){
    $parts = explode(':',$string);
    return (int)$parts[0]*3600 + (int)$parts[1]*60 + (int)$parts[2];
}

function secondsToTime($seconds){
    $ds = 3600*24;
    $days = intdiv($seconds, $ds);
    $seconds = $seconds % $ds;
    $hours = intdiv($seconds,3600);
    $seconds = $seconds % 3600;
    $minutes = intdiv($seconds,60);
    $seconds = $seconds % 60;
    $d = $days>0? $days.' jour(s)':'';
    $h = $hours>9?$hours:'0'.$hours;
    $m = $minutes>9?$minutes:'0'.$minutes;
    $s = $seconds>9?$seconds:'0'.$seconds;
    return $d.' '.$h.':'.$m.':'.$s;
}

Route::get('/clear-cache', function() {
    Artisan::call('cache:clear');
    return "Cache is cleared";
});

Route::get('/', function () {
	return view('auth/login');
});

Route::get('/ip', function () {
	dd(request());
});

function getRows($index,$from,$to,$level,$sessionId){
    $rows = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":'. $index .',"config":{"type":"range", "data":{ "from":'. $from .', "to":'. $to .',"level":'. $level .' }}}&sid='.$sessionId);
    return $rows->json();
}

function getGroup($id){
    $sid = WialonService::getCurrentSession();
    $post = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=core/search_item&params={"id":'. $id .',"flags":25}&sid='.$sid);
    $us = $post['item']['u'];
   // $link = collect($us)->reduce(function($carry,$u){
      //  return Str::length($carry)?$carry.',{"svc":"core/search_item","params":{"id":'.$u.',"flags":27}}':$carry.'{"svc":"core/search_item","params":{"id":'.$u.',"flags":27}}';
   // });

   // $sid = WialonService::getCurrentSession();
   // $link = 'https://hst-api.wialon.com/wialon/ajax.html?svc=core/batch&params=['.$link.']&sid='.$sid;
   // $items = Http::post($link);
    //$units = $items->json();
   // $group = $post->json()['item'];
    //$users = User::all()->where('client_id',$id);
    //return view('Admin/Units/group')->with(compact('group','units'));
    //dd($units->json());

}
//600304729 --> REGAL
Route::get('/templates',function(){
    $service = new WialonService();
    $session_data = $service->getSession();
    $sid = $session_data['session'];
    Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=render/set_locale&params={"tzOffset":3600,"language":"fr"}&sid='.$sid);
    //$tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/get_report_tables&params={}&sid='.$sid);
   // $tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/get_report_data&params={"itemId":600304729,"col":[1]}&sid='.$sid);
    $exec = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":600304729,"reportTemplateId":1, "reportObjectId":600304732,"reportObjectSecId":0, "interval":{ "from":1692345122,"to":1695023700,"flags":0}}&sid='.$sid);
    //$tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/get_report_tables&params={}&sid='.$sid);
    //$tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=core/search_items&params={"spec":{"itemsType":"avl_resource","propName":"sys_name","propValueMask":"*","sortType":"sys_name"},"force":1,"flags":25,"from":0,"to":0}&sid='.$sid);
    $tabs = $exec->json()['reportResult']['tables'];
            $tables=[];
            $donnees = [];
            for($i=0;$i<count($tabs);$i++){
                //$index = $tabs[$i]['rows'];
                //$level = $tabs[$i]['level'];
                //$rows = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":'. $index .',"config":{"type":"range", "data":{ "from":'. $from .', "to":'. $to .',"level":'. $level .' }}}&sid='.$sessionId);
                $lines = getRows($i,0,$tabs[$i]['rows'],$tabs[$i]['level'],$sid);
                //$lines =$this->getRows($i,0,$tabs[$i]['rows'],$tabs[$i]['level'],$this->sid);
                $tables[$i]=[
                    'index'=>$i,
                    'level'=>$tabs[$i]['level'],
                    'label'=>$tabs[$i]['label'],
                    'headers'=>$tabs[$i]['header'],
                    'rows'=>$lines,
                ];
            }
            $data['c'] = $tables[1]['rows'][0]['c'];
            $znrows = $tables[1]['rows'][0]['r'];
            $unites = [];
            foreach($znrows as $row){
                $ut = $row['c'];
                $cu = 0;
                $zones = [];
                $nbj =0; //nombre de jours
                $urows = $row['r'];
                foreach($urows as $urow){
                    $jours = [];
                    $zt=$urow['c'];
                    //$nbj = 0;
                    $jrows = $urow['r'];
                    $cz = 0;

                    foreach($jrows as $jrow){
                        $jt = $jrow['c'];
                        $jd = $jrow['r'];
                        $cj = count($jd);
                        $jours[]=['total'=>$jt,'items'=>$jd,'count'=>$cj];
                        $cz = $cz + $cj;
                    }
                    $nbj = $nbj+count($jours);
                    $zones[] = ['total'=>$zt,'jours'=>$jours,'count'=>$cz,'nbj'=>count($jours)];
                    $cu = $cu + $cz;
                }
                $tz = count($zones); //nombre de zones
                $unites[]=['total'=>$ut,'zones'=>$zones,'count'=>$cu,'nbz'=>$tz,'nbj'=>$nbj];
            }
        $data['unites'] = $unites;
       // $donnees['zones'] = $data;

        //Parcours
       /*  $rows = $tables[0]['rows'];
        $data = [];
        foreach($tables[0]['headers'] as $h){
            $data['headers'][] = $h;
        }
        foreach($rows as $row){
            $data['data'] =
            [
                'total'=>$row['c'],
                'rows'=>$row['r']
            ];
        }
        $donnees['parcours'] = $data; */
       // return Excel::download(new GlobalExport($donnees), 'regal_report_'.rand(10,90).'.xlsx');
        //return view('Rapports.Excel.Regal.zones')->with(compact('data'));
        return $data;
    return $tables[1]['rows'][0];
    //356
});

Route::get('/data', function(){
    $service = new WialonService();
    $session_data = $service->getSession();
    if(isset($session_data['error'])){
        //dd($session_data);
        return redirect('/admin/wialon_login');
    }else{
        $sid = $session_data['session'];
        $this->sid = $sid;
    }

    //$tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=core/search_items&params={"spec":{"itemsType":"avl_resource","propName":"sys_name","propValueMask":"*","sortType":"sys_name"},"force":1,"flags":25,"from":0,"to":0}&sid='.$sid);
    //$tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/get_report_tables&params={}&sid='.$sid);

    //$tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/get_report_data&params={"itemId":23100841,"col":[1,3,4]}&sid='.$sid);
    $exec = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":23100841,"reportTemplateId":3, "reportObjectId":23100861,"reportObjectSecId":0, "interval":{ "from":1642723256,"to":1642806056,"flags":0}}&sid='.$sid);

    $isset = isset($exec->json()['error']);
    if(!$isset){
        //$isset = isset($data['error']);
        if(!$isset){
            $tabs = $exec->json()['reportResult']['tables'];
            $tables=[];
            for($i=0;$i<count($tabs);$i++){
                //$index = $tabs[$i]['rows'];
                //$level = $tabs[$i]['level'];
                //$rows = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":'. $index .',"config":{"type":"range", "data":{ "from":'. $from .', "to":'. $to .',"level":'. $level .' }}}&sid='.$sessionId);
                $lines = getRows($i,0,$tabs[$i]['rows'],$tabs[$i]['level'],$sid);
                //$lines =$this->getRows($i,0,$tabs[$i]['rows'],$tabs[$i]['level'],$this->sid);
                $tables[$i]=[
                    'index'=>$i,
                    'level'=>$tabs[$i]['level'],
                    'label'=>$tabs[$i]['label'],
                    'headers'=>$tabs[$i]['header'],
                    'rows'=>$lines,
                ];
            }
        }

        return response()->json($tables);
    }
});

Route::get('/regal/report','Admin\RapportRegalController@indexExcel');

Route::get('/get/unit',function(){
    $service = new WialonService();
    $session_data = $service->getSession();
    if(isset($session_data['error'])){
        //dd($session_data);
        return redirect('/admin/wialon_login');
    }else{

        $sid = $session_data['session'];
        $this->sid = $sid;
    }
    Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/cleanup_result&params={}&sid='.$sid);
   Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=render/set_locale&params={"tzOffset":3600,"language":"fr"}&sid='.$sid);
   //return $ret;
   $id = 23100861;
   $post = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=core/search_item&params={"id":'. $id .',"flags":25}&sid='.$sid);
    $us = $post['item']['u'];
    //return $us;
    $link = collect($us)->reduce(function($carry,$u){
        return Str::length($carry)?$carry.',{"svc":"core/search_item","params":{"id":'.$u.',"flags":27}}':$carry.'{"svc":"core/search_item","params":{"id":'.$u.',"flags":27}}';
     });

     // $sid = WialonService::getCurrentSession();
      $link = 'https://hst-api.wialon.com/wialon/ajax.html?svc=core/batch&params=['.$link.']&sid='.$sid;
      $items = Http::post($link);
      $units = $items->json();
      return view('test_unit_data')->with(compact('units'));
});

Route::get('/get/unit/data/{id}',function($id){
    //$u = $unit['item']['id'];
    $service = new WialonService();
    $session_data = $service->getSession();
    if(isset($session_data['error'])){
        //dd($session_data);
        return redirect('/admin/wialon_login');
    }else{

        $sid = $session_data['session'];
        $this->sid = $sid;
    }
    Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/cleanup_result&params={}&sid='.$sid);
    Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=render/set_locale&params={"tzOffset":3600,"language":"fr"}&sid='.$sid);
        $tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":23100841,"reportTemplateId":1, "reportObjectId":'. $id .',"reportObjectSecId":0, "interval":{ "from":1640995200,"to":1643673599,"flags":0}}&sid='.$sid);
        $rows0 = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":0,"config":{"type":"range", "data":{ "from":0, "to":6,"level":3 }}}&sid='.$sid);
        $rows1 = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":1,"config":{"type":"range", "data":{ "from":0, "to":6,"level":3 }}}&sid='.$sid);
        $rows2 = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":2,"config":{"type":"range", "data":{ "from":0, "to":6,"level":5 }}}&sid='.$sid);
        $data['consommation'] = $rows0->json();

        // Traitement de la consommation
        $consommations = $rows0->json();
        $donnees = [];
        $i=0;
        foreach($consommations as $consommation){
            $week = $consommation['c'][0];
            $days =[];
            $elt = null;
            if(isset($consommation['r'])){
                $j=0;
                foreach($consommation['r'] as $day){
                    $elt[$j]['jour'] = $day['c'][0];
                    $elt[$j]['debut'] = $day['c'][1]['t'];
                    $elt[$j]['fin'] = $day['c'][2]['t'];
                    if(isset($day['r'])){
                        $k=0;
                        foreach($day['r'] as $conso){
                            $elt[$j]['consommation'][$k]['debut']=$conso['c'][3];
                            $elt[$j]['consommation'][$k]['fin']=$conso['c'][4];
                            $elt[$j]['consommation'][$k]['initial']=$conso['c'][6];
                            $elt[$j]['consommation'][$k]['final']=$conso['c'][7];
                            $elt[$j]['consommation'][$k]['consomme']=$conso['c'][5];
                            $k++;
                        }
                    }
                    $j++;
                    $days = $elt;
                }
            }
            $donnees[$week] = $days;
        }
        $data['conso_format'] = $donnees;
        // Traitement du remplissage
        $rempls = $rows1->json();
        $donnees = [];
        //$coll = collect();
        $i=0;
        foreach($rempls as $rempl){
           // dd($rempl);
           if(isset($rempl['c'][0]['t'])){
            $donnees[$i]['date'] = $rempl['c'][0]['t'];
           }else{
            $donnees[$i]['date'] = '';
           }
            $donnees[$i]['ajout'] = $rempl['c'][2];
            $i++;
            //$donnees[$rempl['c'][0]['t']] = $rempl['c'][2];

        }
        $data['remplissage'] = $rows1->json();
        $col = collect($donnees);
        $group = $col->groupBy(function($item){
            $dt = explode(' ',$item['date']);
            $d = $dt[0];
            return $d;
        });

        $reduced = [];
        $s=[];
        foreach($group as $date=>$items){
            $somme = 0;
            foreach($items as $item){
                $ajout = $item['ajout'];
                $value = str_replace(' ','',$ajout);
                $value = str_replace('l','',$value);
                $value = str_replace('L','',$value);
                $s[] = $value;
                $value = str_replace(',','.',$value);
               // $somme = $somme + $value;
            }
            $reduced[$date] = $somme;
        }

        $data['rempl_format'] = $group;
        $data['rempl_reduced'] = $reduced;
        $data['ss'] = $s;
        $data['baisse'] = $rows2->json();

        dd($data);

});

Route::get('/data/test', function () {
    //return view('test');
    //$response = Http::get('http://example.com');
   /* $session = Session::where('active',1)->first();
    $now = Carbon::now();
    $sid = '';
    if($session){
        if(Carbon::parse($session->updated_at)->diffInMinutes($now)>4){
            $response = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=token/login&params={"token":"b73b4f82d8c8ef7087c80bf2b094fc2c9FA33550DC0CCDA507E0ECF4A32C76198B895EC3","fl":15}');
            $sid = $response->json()['eid'];
            Session::updateOrCreate(['active'=>1],['active'=>0]);
            Session::create(['sid'=>$sid]);
        }else{
            Session::updateOrCreate(['active'=>1],['updated_at'=>$now]);
            $sid = $session->sid;
        }
    }else{
        $response = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=token/login&params={"token":"b73b4f82d8c8ef7087c80bf2b094fc2c9FA33550DC0CCDA507E0ECF4A32C76198B895EC3","fl":15}');
        $sid = $response->json()['eid'];
        //Session::updateOrCreate(['active'=>1],['active',0]);
        Session::create(['sid'=>$sid]);
    }
*/
    $service = new WialonService();
    $session_data = $service->getSession();
    if(isset($session_data['error'])){
        //dd($session_data);
        return redirect('/admin/wialon_login');
    }else{

        $sid = $session_data['session'];
        $this->sid = $sid;
    }
   // Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=core/logout&params={}&sid='.$sid);

    //Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=render/set_locale&params={"tzOffset":1,"language":"fr","formatDate":"%E-%m-%Y %H:%M:%S","density":1}&sid='.$sid);
    //$tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=core/search_items&params={"spec":{"itemsType":"avl_unit","propName":"sys_name","propValueMask":"*","sortType":"sys_name"},"force":1,"flags":25,"from":0,"to":0}&sid='.$sid);
    //dd($tables->json());
   // $tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/get_report_tables&params={}&sid='.$sid);

   // $tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/get_report_data&params={"itemId":23100841,"col":[1,3,4]}&sid='.$sid);
   // return $tables->json();
    Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/cleanup_result&params={}&sid='.$sid);
   Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=render/set_locale&params={"tzOffset":3600,"language":"fr"}&sid='.$sid);
   //return $ret;
   $id = 23100861;
   $post = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=core/search_item&params={"id":'. $id .',"flags":25}&sid='.$sid);
    $us = $post['item']['u'];
    //return $us;
    $link = collect($us)->reduce(function($carry,$u){
        return Str::length($carry)?$carry.',{"svc":"core/search_item","params":{"id":'.$u.',"flags":27}}':$carry.'{"svc":"core/search_item","params":{"id":'.$u.',"flags":27}}';
     });

     // $sid = WialonService::getCurrentSession(); 23104622
      $link = 'https://hst-api.wialon.com/wialon/ajax.html?svc=core/batch&params=['.$link.']&sid='.$sid;
      $items = Http::post($link);
      $units = $items->json();
    $data = [];
   /* foreach($units as $unit){
        $u = $unit['item']['id'];
        $tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":23100841,"reportTemplateId":4, "reportObjectId":'. $u .',"reportObjectSecId":0, "interval":{ "from":1640995200,"to":1646413232,"flags":0}}&sid='.$sid);
        $rows0 = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":0,"config":{"type":"range", "data":{ "from":0, "to":6,"level":4 }}}&sid='.$sid);
        $rows1 = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":1,"config":{"type":"range", "data":{ "from":0, "to":6,"level":3 }}}&sid='.$sid);
        $rows2 = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":2,"config":{"type":"range", "data":{ "from":0, "to":6,"level":2 }}}&sid='.$sid);
        //return $tables->json()['report'];
        $data[$unit['item']['nm']]['consommation'] = $rows0->json();
        $data[$unit['item']['nm']]['remplissage'] = $rows1->json();
        $data[$unit['item']['nm']]['baisse'] = $rows2->json();
    } */
    $tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":23100841,"reportTemplateId":4, "reportObjectId":23104622,"reportObjectSecId":0, "interval":{ "from":1640995200,"to":1646413232,"flags":0}}&sid='.$sid);

        $tabs = $tables['reportResult']['tables'];
       // return $tabs;
        $ts = [];
        for($i=0;$i<count($tabs);$i++){
            $elt['name'] = $tabs[$i]['name'];
            $elt['index'] = $i;
            $elt['label'] = $tabs[$i]['label'];
            $elt['level'] = $tabs[$i]['level'];
            $ts[] = $elt;
        }
       // return $ts;
        foreach($ts as $elt){
            $i = $elt['index'];
            //return $i;
            $label = explode(' ',$elt['label'])[0];
            $rows = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":'. $i .',"config":{"type":"range", "data":{ "from":0, "to":6,"level":'. $elt['level'].' }}}&sid='.$sid);
            $data[$label] = $rows->json()[0];
        }
      // return $data;
        $donnees=[];
        if(isset($data['Consommation'])){
            $donnees['Consommation'] = $data['Consommation']['r'][0];
            if(isset($data['Remplissages'])){
                //$donnees['Remplissages'] = $data['Remplissages']['r'][0];
                $remplissages = $data['Remplissages']['r'][0]['r'];
                $rempl = [];
                foreach($remplissages as $remplissage){
                    $c = $remplissage['c'];
                    $rempl[] = ['time'=>$c[1]['t'],'value'=>$c[5]];
                   // $donnees['Remplissages'][$c[1]['t']] = $c[5];
                }
                $rempl = collect($rempl);
                $donnees['Remplissages'] = $rempl->groupBy(function($item){
                    $ils = explode(' ',$item['time']);
                    return $ils[0];
                });
            }
            if(isset($data['Baisses'])){
                $baisses = $data['Baisses']['r'];
                $bs = [];
                foreach($baisses as $baisse){
                    $c = $baisse['c'];
                    $bs[] = ['time'=>$c[1]['t'],'value'=>$c[4]];
                    //$date = Carbon::parse($c[1]['t']);
                    //$donnees['Baisses'][$c[1]['t']] = $c[4];
                }
                $bs = collect($bs);
                $donnees['Baisses'] = $bs->groupBy(function($item){
                    $ils = explode(' ',$item['time']);
                    return $ils[0];
                });
            }
            if(isset($data['Heures'])){
                $heures = $data['Heures']['r'];
                if(isset($heures[0]['r'])){
                    $hours = $heures[0]['r'];
                    $biem = [];
                    foreach($hours as $hour){
                        $c = $hour['c'];
                        //$date = Carbon::parse($c[1]['t']);
                        $d = explode(' ',$c[2]['t'])[0];
                        $v = timeToSeconds($c[3]);
                       // $d = Carbon::createFromFormat('H:i:s',$a)->addHours(intval($b))->addHours((intval($c)));
                        if(isset($biem[$d])){
                            $seconds = $biem[$d]['seconds'] + $v;
                            $interval = secondsToTime($seconds);
                            $biem[$d] = ['seconds'=>$seconds,'interval'=>$interval];
                          // $dt = Carbon::parse($biem[$d])->format('H:i:s');
                           //$biem[$d] = Carbon::createFromFormat('H:i:s',$biem[$d])->addHours(intval($c[3]));
                        }else{
                          $seconds = $v;
                          $interval =secondsToTime($seconds);
                          $biem[$d] = ['seconds'=>$seconds,'interval'=>$interval];
                         // $biem[$d] = $v;
                          //$biem[$d] = $c[3];
                        }

                        //$donnees['Heures'][$c[2]['t']] = timeToSeconds($c[3]);
                    }
                    //$biem = collect($biem);
                  /*  $donnees['Heures'] = [];
                    foreach($biem as $k=>$v){
                        if(isset($donnees['Heures'][$k])){
                            $donnees['Heures'][$k] = $donnees['Heures'][$k] + $v;
                        }else{
                            $donnees['Heures'][$k] = $v;
                        }
                    }
                    */
                    $donnees['Heures'] = $biem;
                }

            }


        }
      // return (new UnitConsoByWeekExport($donnees))->download('unit_test.xlsx');
       // return $donnees;
        $unit = $donnees;
        return view('Rapports.Excel.Sporafric.unit_conso_by_week')->with(compact('unit'));
        $rows0 = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":0,"config":{"type":"range", "data":{ "from":0, "to":6,"level":4 }}}&sid='.$sid);
        $rows1 = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":1,"config":{"type":"range", "data":{ "from":0, "to":6,"level":3 }}}&sid='.$sid);
        $rows2 = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":2,"config":{"type":"range", "data":{ "from":0, "to":6,"level":2 }}}&sid='.$sid);
        $data['consommation'] = $rows0->json();
        $data['remplissage'] = $rows1->json();
        $data['baisse'] = $rows2->json();
    return $data;

    Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=render/set_locale&params={"tzOffset":3600,"language":"fr"}&sid='.$sid);
   $tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":23100841,"reportTemplateId":4, "reportObjectId":23104650,"reportObjectSecId":0, "interval":{ "from":1640995200,"to":1643673599,"flags":0}}&sid='.$sid);
   //return $tables->json();
   $rows = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":2,"config":{"type":"range", "data":{ "from":0, "to":6,"level":3 }}}&sid='.$sid);
    return $rows->json();

    // ----> report : https://hst-api.wialon.com/wialon/ajax.html?svc=report%2Fexec_report&params=%7B%22reportResourceId%22%3A20564896%2C%22reportTemplateId%22%3A3%2C%20%22reportObjectId%22%3A20837054%2C%22reportObjectSecId%22%3A0%2C%20%22interval%22%3A%7B%20%22from%22%3A1357938000%2C%20%22to%22%3A1358715599%2C%20%22flags%22%3A0%20%7D%20%7D&sid=31e5b49c482a9e9cd7f81776b8628808
    //dd($sid);
   // $rows = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report%2Fselect_result_rows&params={"tableIndex":1,"config":{"type":"range", "data":{ "from":0, "to":9,"level":2 }}}&sid=31eb77591548e88c146780b00accaf75');
    //$rsp = $rows->json();
   // return response()->json($rsp);
    //dd(!$rows->json()['error']);
    // $clear_session = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/cleanup_result&params={}&sid='.$sid);
   //$tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/get_report_tables&params={}&sid='.$sid);
    //$tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=core/search_items&params={"spec":{"itemsType":"avl_resource","propName":"sys_name","propValueMask":"*","sortType":"sys_name"},"force":1,"flags":25,"from":0,"to":0}&sid='.$sid);
    //$tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/get_report_data&params={"itemId":23045518,"col":[1,2]}&sid='.$sid);
//    $tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":23045518,"reportTemplateId":2, "reportObjectId":23045554,"reportObjectSecId":0, "interval":{ "from":1639703605,"to":1639782805,"flags":0}}&sid='.$sid);
    //$rows = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":1,"config":{"type":"range", "data":{ "from":0, "to":9,"level":2 }}}&sid='.$sid);
   // dd($rows->json());
    // $post = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=core/batch&params=[{"svc":"core/search_item","params":{"id":23752993,"flags":1025}},{"svc":"core/search_item","params":{"id":23753002,"flags":1025}},{"svc":"core/search_item","params":{"id":23979299,"flags":1025}}]&sid='.$sid);

    //$tbls = $post->json();
    //$data = [];
    //$tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/get_report_data&params={"itemId":20564896,"col":[1,2,3]}&sid='.$sid);
    /* foreach($tbls as $tbl){
        if($tbl['ct'] == 'avl_unit'){
            echo '---------------------------------------------------------';
            echo ' |  id : ' .$tbl['id'] . ' - name : '.$tbl['n']. '- type : '.$tbl['ct'] . '  |  '.PHP_EOL;
            echo '---------------------------------------------------------';
        }
    } */

    //$tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=core/search_items&params={"spec":{"itemsType":"avl_resource","propName":"sys_name","propValueMask":"*","sortType":"sys_name"},"force":1,"flags":25,"from":0,"to":0}&sid='.$sid);

   return response()->json($tables->json());



    //dd($tables->json());
    //dd($clear_session->json()['error']==0);
});


Route::get('units/groups/','UnitController@getGroups');

Route::get('number/test',function(){
    $v = "4";
    if(is_numeric($v)){
        $int = (int)$v;
        $float = (float)$v;
        $rst = $float - $int;
        return response()->json($rst==0);
    }
    return response()->json("->faux");
});



//Auth::routes();
Route::get('/logout', 'Auth\LoginController@logout')->name('logout');
Route::get('/home', 'HomeController@index')->name('home');
Route::get('/wialon_login', 'Auth\LoginController@wialon')->name('wialon_login');

Route::prefix('admin')
    ->namespace('Admin')
    ->middleware(['auth','admin'])
    ->name('admin.')
    ->group(function(){
        Route::get('/dashboard','DashboardController');
        Route::get('/wialon_login', 'DashboardController@wialon');
        Route::get('/save-token', 'DashboardController@saveToken');
        Route::resource('/unites', 'UniteController');
        Route::post('/unite/data','UniteController@loadData');
        Route::get('/unite/data/','UniteController@getData');
        //Route::resource('/clients', 'ClientController');
        Route::post('unit/compte/add','UnitController@addUserToGroup');
        Route::get('clients','UnitController@getGroups');
        Route::post('/client/add/unit','ClientController@addUnite');
        Route::get('/categories', 'UniteController@getCategories');
        Route::get('/rapports', 'RapportController@index');
        Route::get('/compte', 'CompteController@index');
       // Route::get('/compte/enable/{id}', 'CompteController@enable');
        Route::post('/comptes', 'CompteController@store');
        Route::get('/compte/enable/{id}', 'CompteController@enable');
        Route::get('/compte/disable/{id}', 'CompteController@disable');
        Route::get('units/groups','UnitController@getGroups');
        Route::get('group/{id}','UnitController@getGroup');
        Route::post('report/cm-convoi','RapportController@cmConvoi');
        Route::post('report/hotel-elais','RapportController@hotelElaisExcel');
        Route::post('report/regal','RapportRegalController@indexExcel');
        Route::get('/report/pdf/cm-convoi','RapportController@cmConvoiPdf');
        Route::get('/report/pdf/hotel-elai','RapportController@hotelElaisPdf');
        Route::get('/report/excel/cm-convoi','RapportController@cmConvoiExcel');
        Route::get('/report/excel/hotel-elais','RapportController@hotelElaisExcel');
        Route::get('/report/excel/sporafric','RapportController@sporafricExcel');

        Route::get('/report/excel/hotel-elais-parcours','RapportController@hotelElaisParcoursExcel');
        Route::get('/report/excel/hotel-elais-parkings','RapportController@hotelElaisParkingsExcel');
        Route::get('/report/excel/hotel-elais-week-end','RapportController@hotelElaisWeekendExcel');
        Route::post('/report/excel/hotel-elais-violations','RapportController@hotelElaisViolationsExcel');
        Route::get('/report/excel/hotel-elais-eco','RapportController@hotelElaisEcoExcel');
        Route::get('/report/excel/hotel-elais-nuit','RapportController@hotelElaisNuitExcel');
        Route::post('/report/excel/conso','RapportController@getGroupConso');
    });

    Route::get('/test/get_last_params/{id}','Client\DashboardController@testLastParams');
    Route::get('/test', function(){
        return view('Client/test');
    });

    Route::prefix('client')
    ->namespace('Client')
    ->middleware(['auth','client','check.active'])
    ->name('client.')
    ->group(function(){
        Route::get('/dashboard','DashboardController@index');
        Route::get('/item/{id}','DashboardController@getItem');
        Route::get('/wialon_login', 'DashboardController@wialon');
        Route::get('/save-token', 'DashboardController@saveToken');
        Route::resource('/unites', 'UniteController');
        Route::post('/unite/data','UniteController@loadData');
        Route::get('/unite/data/','UniteController@getData');
        Route::get('/item/get_last_params/{id}','DashboardController@getLastParams');
        Route::get('/item/load_last_messages/{id}','DashboardController@loadLastMessages');
        //Route::resource('/clients', 'ClientController');
        Route::get('/test/item/get_last_params/{id}','DashboardController@testLastParams');
        Route::get('/units','DashboardController@getUnits');

        Route::get('/rapports', 'RapportController@index');
        Route::get('/compte', 'CompteController@index');

        Route::post('report/cm-convoi','RapportController@cmConvoi');
        Route::post('report/hotel-elais','RapportController@hotelElaisExcel');
        Route::get('/report/pdf/cm-convoi','RapportController@cmConvoiPdf');
        Route::get('/report/pdf/hotel-elai','RapportController@hotelElaisPdf');
        Route::get('/report/excel/cm-convoi','RapportController@cmConvoiExcel');
        Route::get('/report/excel/hotel-elais','RapportController@hotelElaisExcel');

        Route::get('/report/excel/hotel-elais-parcours','RapportController@hotelElaisParcoursExcel');
        Route::get('/report/excel/hotel-elais-parkings','RapportController@hotelElaisParkingsExcel');
        Route::get('/report/excel/hotel-elais-week-end','RapportController@hotelElaisWeekendExcel');
        Route::get('/report/excel/hotel-elais-violations','RapportController@hotelElaisViolationsExcel');
        Route::get('/report/excel/hotel-elais-eco','RapportController@hotelElaisEcoExcel');
        Route::get('/report/excel/hotel-elais-nuit','RapportController@hotelElaisNuitExcel');
    });


//Chargement des messages avec valeurs de capteurs deduits ->https://hst-api.wialon.com/wialon/ajax.html?svc=messages/load_last&params={"itemId":21678398,"loadCount":1,"lastCount":1,"lastTime":1647060932,"flags":0,"flagsMask":0}&sid=31928ef43f1a7c50394229b009b18413





Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
