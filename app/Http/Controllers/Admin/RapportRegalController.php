<?php

namespace App\Http\Controllers\Admin;

use App\Exports\Regal\GlobalExport;
use App\Exports\Regal\LogExport;
use App\Helpers\WialonService;
use App\Http\Controllers\Controller;
use App\Models\Parametre;
use App\Models\Session;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;
use PDF;
use App\Helpers\DateTime;
use App\Exports\Sporafric\UnitConsoByWeekExport;

class RapportRegalController extends Controller
{

    protected $data;

    protected $eco;
    protected $nuit;
    protected $position =3;
    protected $init = 0;
    protected $init_eco = 0;
    protected $sid;
   protected $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
   protected $jours = ['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche'];

    public function __construct(){
       // $this->position = 4;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    private function getToken(){
        $param = Parametre::find(1);
        return $param->token;
    }

    private function connect(){
        $response = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=token/login&params={"token":"'. $this->getToken() .'","fl":15}');
        return $response;
    }

    private function getSession(){
        $session = Session::where('active',1)->first();
        $now = Carbon::now();
        $sid = '';
        if($session){
            if(Carbon::parse($session->updated_at)->diffInMinutes($now)>4){
                $response = $this->connect();
               //dd($response);
               if(isset($response->json()['error'])){
                    if($response->json()['error']==8){
                       //dd("Erreur d'authentification");
                        return redirect('admin/wialon_login');
                    }else{
                        return redirect('admin/wialon_login');
                    }
               }else{
                $sid = $response->json()['eid'];
                Session::updateOrCreate(['active'=>1],['active'=>0]);
                Session::create(['sid'=>$sid]);
               }
            }else{
                Session::updateOrCreate(['active'=>1],['updated_at'=>$now]);
                $sid = $session->sid;
            }
        }else{
            $response = $this->connect();
            $sid = $response->json()['eid'];
            Session::create(['sid'=>$sid]);
        }

        $this->sid = $sid;
        //dd($this->sid);
      }



    public function indexExcel(Request $request){
        $service = new WialonService();
        $session_data = $service->getSession();
        if(isset($session_data['error'])){
            //dd($session_data);
            return redirect('/admin/wialon_login');
        }else{
            $sid = $session_data['session'];
            $this->sid = $sid;
        }
        //$reportResourceId = 23045518;
       // $reportObjectId = 23045554;
        $this->getSession();
        $debut = $request->debut;
        $fin = $request->fin;
        $debut = Carbon::parse($debut);
        $from = $debut->timestamp;
        $fin = Carbon::parse($fin);
        $to = $fin->timestamp;
        Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=render/set_locale&params={"tzOffset":3600,"language":"fr"}&sid='.$sid);
        $exec = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":600304729,"reportTemplateId":1, "reportObjectId":600304732,"reportObjectSecId":0, "interval":{ "from":'. $from .',"to":'. $to .',"flags":0}}&sid='.$sid);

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
    $donnees['zones'] = $data;

    //Parcours
    $rows = $tables[0]['rows'];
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
    $donnees['parcours'] = $data;
    
    return Excel::download(new GlobalExport($donnees), 'regal_report_'.$debut.'-'. $fin.'.xlsx');
    }





}
