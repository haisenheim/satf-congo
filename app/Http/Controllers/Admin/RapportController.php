<?php

namespace App\Http\Controllers\Admin;

use App\Exports\CmConvoiExport;
use App\Exports\ElaisEcoExport;
use App\Exports\ElaisExport;
use App\Exports\ElaisNuitExport;
use App\Exports\ElaisParkingsExport;
use App\Exports\ElaisViolationsExport;
use App\Exports\ElaisWeekendExport;
use App\Exports\Sporafric\GroupByWeekExport;
use App\Exports\Sporafric\GroupConsoByWeekExport;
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

class RapportController extends Controller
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


      public function index()
    {
        //
        return view('/Admin/Rapports/index');
    }



    public function cmConvoi(Request $request){

        $service = new WialonService();
        $session_data = $service->getSession();
        if(isset($session_data['error'])){
            //dd($session_data);
            return redirect('/admin/wialon_login');
        }else{
            $sid = $session_data['session'];
            $this->sid = $sid;
        }
        $debut = $request->debut;
        $fin = $request->fin;
        $debut = Carbon::parse($debut);
        $from = $debut->timestamp;
        $fin = Carbon::parse($fin);
        $to = $fin->timestamp;
        $exec = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":20564896,"reportTemplateId":3, "reportObjectId":20837054,"reportObjectSecId":0, "interval":{ "from":'.$from.',"to":'.$to.',"flags":0}}&sid='.$this->sid);
        $isset = isset($exec->json()['error']);
        if(!$isset){
            $rows = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":1,"config":{"type":"range", "data":{ "from":0, "to":9,"level":2 }}}&sid='.$this->sid);
            $data = $rows->json();
            $isset = isset($data['error']);
            $tds = [];
            if(!$isset){
                foreach($data as $dt){
                    if(is_array($dt)){
                        $c = $dt['c']; $rows = $dt['r'];
                        foreach($rows as $row){
                            if(is_array($row)){
                                $cl = $row['c'];
                                if(is_array($cl)){
                                $tds[] = [
                                    'immat'=>$cl[0],
                                    'time'=>is_array($cl[1])?Carbon::parse($cl[1]['t']):null,
                                    'description'=>is_array($cl[2])?$cl[2]['t']:'---'
                                ];
                                }
                            }
                        }
                    }
                }
                //dd($tds);
                $collect = collect($tds);
                $tds = $collect->groupBy('immat');
                //dd($tds);
                $bolds = [];
               $i = 4;
               foreach($tds as $k=>$v){
                $bolds[] = $i;
                $i = $i + count($v) + 1;
               }
                return Excel::download(new CmConvoiExport($tds,$bolds), 'cm-convoi'.$from.'.xlsx');
                //return view('/Admin/Rapports/cm-convoi')->with(compact('data','tds','debut','fin'));
            }else{
                return response()->json('Une erreur est survenue. Code : '. $exec->json()['error'],486);
            }
        }else{
            if($exec->json()['error']==1){
                $response = $this->connect();
                if(isset($response->json()['error'])){
                    if($response->json()['error']==8){
                        return redirect('admin/wialon_login');
                    }
                }
                $sid = $response->json()['eid'];
                Session::updateOrCreate(['active'=>1],['active'=>0]);
                Session::create(['sid'=>$sid]);
                return back();
            }
            return response()->json('Une erreur est survenue lors de l\'execution du rapport. Code : '. $exec->json()['error'],486);
        }
    }

    public function hotelElais(Request $request){
        $reportResourceId = 23045518;
        $reportObjectId = 23045554;
        $sid = $this->getSession();
        //dd($sid);
        $debut = $request->debut;
        $fin = $request->fin;
        $debut = Carbon::parse($debut);
        $from = $debut->timestamp;
        $fin = Carbon::parse($fin);
        $to = $fin->timestamp;
        $exec = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":'. $reportResourceId .',"reportTemplateId":2, "reportObjectId":'. $reportObjectId .',"reportObjectSecId":0, "interval":{ "from":'.$from.',"to":'.$to.',"flags":0}}&sid='.$sid);
        $isset = isset($exec->json()['error']);
        if(!$isset){
            $rows = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":1,"config":{"type":"range", "data":{ "from":0, "to":9,"level":2 }}}&sid='.$sid);
            $data = $rows->json();
            $isset = isset($data['error']);
            $tds = [];
            if(!$isset){
                //dd($exec->json());
                $tabs = $exec->json()['reportResult']['tables'];
                //dd($tabs);
            $tables=[];
            for($i=0;$i<count($tabs);$i++){
                $lines =$this->getRows($i,0,$tabs[$i]['rows'],$tabs[$i]['level'],$sid);
                //dd($lines);
                $tables[$i]=[
                    'index'=>$i,
                    'level'=>$tabs[$i]['level'],
                    'label'=>$tabs[$i]['label'],
                    'headers'=>$tabs[$i]['header'],
                    'rows'=>$lines,
                ];
            }
               return response()->json($tables);
               // return view('/Admin/Rapports/cm-convoi')->with(compact('data','tds','debut','fin'));
            }else{
                return response()->json('Une erreur est survenue. Code : '. $exec->json()['error'],486);
            }
        }else{
            if($exec->json()['error']==1){
                $response = $this->connect();
                if(isset($response->json()['error'])){
                    if($response->json()['error']==8){
                        return redirect('admin/wialon_login');
                    }
                }
                //dd($response->json());
                $sid = $response->json()['eid'];
                Session::updateOrCreate(['active'=>1],['active'=>0]);
                Session::create(['sid'=>$sid]);
                return back();
            }
            return response()->json('Une erreur est survenue lors de l\'execution du rapport. Code : '. $exec->json()['error'],486);
        }
    }

    public function hotelElaisExcel__(Request $request){
        $reportResourceId = 23045518;
        $reportObjectId = 23045554;
        $sid = $this->getSession();
        //dd($sid);
        $debut = $request->debut;
        $fin = $request->fin;
        $debut = Carbon::parse($debut);
        $from = $debut->timestamp;
        $fin = Carbon::parse($fin);
        $to = $fin->timestamp;
        $exec = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":'. $reportResourceId .',"reportTemplateId":2, "reportObjectId":'. $reportObjectId .',"reportObjectSecId":0, "interval":{ "from":'.$from.',"to":'.$to.',"flags":0}}&sid='.$sid);
        $isset = isset($exec->json()['error']);
        if(!$isset){
            $rows = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":1,"config":{"type":"range", "data":{ "from":0, "to":9,"level":2 }}}&sid='.$sid);
            $data = $rows->json();
            $isset = isset($data['error']);
            $tds = [];
            if(!$isset){
                //dd($exec->json());
                $tabs = $exec->json()['reportResult']['tables'];
                //dd($tabs);
            $tables=[];
            for($i=0;$i<count($tabs);$i++){
                $lines =$this->getRows($i,0,$tabs[$i]['rows'],$tabs[$i]['level'],$sid);
                //dd($lines);
                $tables[$i]=[
                    'index'=>$i,
                    'level'=>$tabs[$i]['level'],
                    'label'=>$tabs[$i]['label'],
                    'headers'=>$tabs[$i]['header'],
                    'rows'=>$lines,
                ];
            }
               return response()->json($tables);
               // return view('/Admin/Rapports/cm-convoi')->with(compact('data','tds','debut','fin'));
            }else{
                return response()->json('Une erreur est survenue. Code : '. $exec->json()['error'],486);
            }
        }else{
            if($exec->json()['error']==1){
                $response = $this->connect();
                if(isset($response->json()['error'])){
                    if($response->json()['error']==8){
                        return redirect('admin/wialon_login');
                    }
                }
                //dd($response->json());
                $sid = $response->json()['eid'];
                Session::updateOrCreate(['active'=>1],['active'=>0]);
                Session::create(['sid'=>$sid]);
                return back();
            }
            return response()->json('Une erreur est survenue lors de l\'execution du rapport. Code : '. $exec->json()['error'],486);
        }
    }

    private function is_entier($v){
        if(is_numeric($v)){
            $int = (int)$v;
            $float = (float)$v;
            $rst = $float - $int;
            return $rst==0;
        }
        return false;
    }

    private function getParcours($rows){
        $this->data['parcours']['style']=[];
        $i = 4;
        foreach($rows as $row){
            $groupe = $row['c'];
            $ls = $row['r'];
            $this->data['parcours']['style'][] = $i;
            $i = $i + count($ls)+1;
            $this->data['parcours']['data'][]=[
                $groupe[0],
                $groupe[1],
                $groupe[2],
                isset($groupe[3]['t'])?$groupe[3]['t']:'-',
                isset($groupe[4]['t'])?$groupe[4]['t']:'-',
                $groupe[5],
                $groupe[6],
                $groupe[7],
                isset($groupe[8]['t'])?$groupe[8]['t']:'-'
            ];
            foreach($ls as $lr){
                $l = $lr['c'];
                $this->data['parcours']['data'][]=[
                    $l[0],
                    $l[1],
                    $l[2],
                    isset($l[3]['t'])?Carbon::parse($l[3]['t']):'-',
                    isset($l[4]['t'])?Carbon::parse($l[4]['t']):'-',
                    $l[5],
                    $l[6],
                    $l[7],
                    isset($l[8]['t'])?$l[8]['t']:'-',
                ];
            }
        }
    }

    private function getParkings($rows){
        $this->data['parkings']['style']=[];
            $i = 4;
            //dd($rows);
            foreach($rows as $row){
               // var_dump($row);
                if(is_array($row)){
                    //echo '------------- tableau -------------------- <br>\n';
                   $groupe = $row['c'];
                    $ls = $row['r'];
                    $this->data['parkings']['style'][] = $i;
                    $i = $i + count($ls)+1;
                    $this->data['parkings']['data'][]=[
                        $groupe[0],
                    isset($groupe[1]['t'])?Carbon::parse($groupe[1]['t']):'-',
                    isset($groupe[2]['t'])?Carbon::parse($groupe[2]['t']):'-',
                        $groupe[3],
                        $groupe[4],
                        isset($groupe[5]['t'])?$groupe[5]['t']:'-',
                    ];
                    foreach($ls as $lr){
                        $l = $lr['c'];
                        $this->data['parkings']['data'][]=[
                            $l[0],
                            isset($l[1]['t'])?Carbon::parse($l[1]['t']):'-',
                            isset($l[2]['t'])?Carbon::parse($l[2]['t']):'-',
                            $l[3],
                            $l[4],
                            isset($l[5]['t'])?$l[5]['t']:'-'
                        ];
                    }
                }else{
                    $this->data['parkings']['data']=[];
                }

            }
    }

    private function getWeekend($rows){
        //dd($rows);
        $this->data['weekend']['style']=[];
        $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
        $jours = ['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche'];
        $jrs = 3;
        $gvs = 0;
        $vs = 0;
        foreach($rows as $row){

            $this->data['weekend']['style'][] = ++$jrs;
            if(is_array($row)){
            $groupe = $row['c'];
            $vehicules = $row['r'];

           if(is_array($groupe[1])){

                if(in_array($groupe[0],$days)){
                    $p = array_search($groupe[0],$days);
                    $cell1 = $jours[$p];
                }
                else{
                    $cell1 = $groupe[0];
                }
                $this->data['weekend']['data'][]=[
                    $cell1,
                    DateTime::convertToFr(Carbon::parse($groupe[1]['t'])),
                    $groupe[2]['t'],
                    DateTime::convertToFr(Carbon::parse($groupe[3]['t'])),
                    $groupe[4]['t'],
                    $groupe[5],
                    $groupe[6],
                    $groupe[7],
                    $groupe[8]['t'],
                ];
            }
            else{

            }
            foreach($vehicules as $vehicule){

                $vc = $vehicule['c'];
                $vr = $vehicule['r'];
                $this->data['weekend']['style'][] = ++$jrs;
                $jrs = count($vr) + $jrs;
                if(is_array($vc[1])){
                    $this->data['weekend']['data'][]=[
                        $vc[0],
                        DateTime::convertToFr(Carbon::parse($vc[1]['t'])),
                        $vc[2]['t'],
                        DateTime::convertToFr(Carbon::parse($vc[3]['t'])),
                        $vc[4]['t'],
                        $vc[5],
                        $vc[6],
                        $vc[7],
                        $vc[8]['t'],
                    ];
                }
                //dd($vr);
                foreach($vr as $vls){
                   // $vlc = $vls['c'];
                   //$i++;
                    $vl = $vls['c'];
                    if(is_array($vl[1])){
                        $this->data['weekend']['data'][]=[
                            $vl[0],
                          DateTime::convertToFr(Carbon::parse($vl[1]['t'])),
                            $vl[2]['t'],
                           DateTime::convertToFr(Carbon::parse($vl[3]['t'])),
                            $vl[4]['t'],
                            $vl[5],
                            $vl[6],
                            $vl[7],
                            $vl[8]['t'],
                        ];
                    }

                }
            }
        }else{
            $this->data['weekend']['data']=[];
        }

        }
    }

    private function getViolations($rows,$cursor=3){
       $this->init++;
       $this->position++;
       $i = $cursor;

        //$this->position==4? $i = $this;
        //dd($rows);
       if($this->init==1){
        $this->data['violations']['style']=[];
        $this->data['violations']['data']=[];
       }
        foreach($rows as $row){
            if(is_array($row)){
                $c = $row['c'];
               if(isset($row['r'])){
                    $this->data['violations']['style'][] = $c[0];
                }
               // $i++;
                /*
                if(strlen($c[0]<=3)){
                    $this->data['violations']['style'][] = $i+1;
                }
                */
                $i++;
                //$this->position = $this->position + 1;
                $this->data['violations']['data'][] = [
                    $c[0],
                    $c[1],
                    isset($c[2]['t'])?$c[2]['t']:$c[2],
                    $c[3],
                    isset($c[4]['t'])?$c[4]['t']:$c[4],
                    $c[5],
                ];
                if(isset($row['r'])){
                    //$this->data['violations']['style'][] = ++$i;
                    $r = $row['r'];
                    $this->getViolations($r);
                }
            }
      }
    }

    private function getEco($rows){
        //dd($this->init);
       if(!$this->init_eco){
        $this->data['eco']['style']=[];
        $this->data['eco']['data']=[];
       }
       $this->init++;
        foreach($rows as $row){
          // dd($row['r'][0]);
            if(is_array($row)){
            $c = $row['c'];
            if($c[1]==''){
                $this->data['eco']['style'][] = $c[0];
            }
            $this->data['eco']['data'][]= [
                $c[0],
                $c[1],
                isset($c[2]['t'])?$c[2]['t']:$c[2],
                isset($c[3]['t'])?$c[3]['t']:$c[3],
                $c[4],
                $c[5],
            ];
            if(isset($row['r'])){
                $r = $row['r'];
                $this->getEco($r);
            }
         }else{
            $this->data['eco']['data'] =[];
         }
        }
    }

    private function getNuit($rows){
        $this->position = 4;
        $this->data['nuit']['style']=[];
       // dd($rows);
        foreach($rows as $row){
            //dd($row);
            if(is_array($row)){
            $c = $row['c'];
            if(isset($row['r'])){
                $this->data['nuit']['style'][]=$this->position;
            }
            $this->position = $this->position + 1;
            $this->data['nuit']['data'][] = [
                $c[0],
                isset($c[1]['t'])?$c[1]['t']:$c[1],
                isset($c[2]['t'])?$c[2]['t']:$c[2],
                isset($c[3]['t'])?$c[3]['t']:$c[3],
                isset($c[4]['t'])?$c[4]['t']:$c[4],
                isset($c[5]['t'])?$c[5]['t']:$c[5],
                isset($c[6]['t'])?$c[6]['t']:$c[6],
                isset($c[7]['t'])?$c[7]['t']:$c[7],
            ];
            if(isset($row['r'])){
                $r = $row['r'];
                $this->getNuit($r);
            }
            }else{
                $this->data['nuit']['data'] =[];
            }
        }
    }

    public function hotelElaisParcoursExcel(Request $request){

    }

    public function hotelElaisParkingsExcel(Request $request){
        $reportResourceId = 23045518;
        $reportObjectId = 23045554;
        $sid = $this->getSession();
        $debut = $request->debut;
        $fin = $request->fin;
        $debut = Carbon::parse($debut);
        $from = $debut->timestamp;
        $fin = Carbon::parse($fin);
        $to = $fin->timestamp;
        $exec = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":'. $reportResourceId .',"reportTemplateId":2, "reportObjectId":'. $reportObjectId .',"reportObjectSecId":0, "interval":{ "from":'.$from.',"to":'.$to.',"flags":0}}&sid='.$sid);
        $isset = isset($exec->json()['error']);
        if(!$isset){
            $isset = isset($data['error']);
            if(!$isset){
            $tabs = $exec->json()['reportResult']['tables'];
            $tables=[];
            for($i=0;$i<count($tabs);$i++){
                $lines =$this->getRows($i,0,$tabs[$i]['rows'],$tabs[$i]['level'],$sid);
                $tables[$i]=[
                    'index'=>$i,
                    'level'=>$tabs[$i]['level'],
                    'label'=>$tabs[$i]['label'],
                    'headers'=>$tabs[$i]['header'],
                    'rows'=>$lines,
                ];
            }
            $data=[];
            $bold=[];
            $i = 4;
            foreach($tables[1]['rows'] as $row){
                $groupe = $row['c'];
                $ls = $row['r'];
                $bold[] = $i;
                $i = $i + count($ls)+1;
                $data[]=[
                    $groupe[0],
                   Carbon::parse($groupe[1]['t']),
                   Carbon::parse($groupe[2]['t']),
                    $groupe[3],
                    $groupe[4],
                    $groupe[5]['t']
                ];
                foreach($ls as $lr){
                    $l = $lr['c'];
                    $data[]=[
                        $l[0],
                       Carbon::parse($l[1]['t']),
                       Carbon::parse($l[2]['t']),
                        $l[3],
                        $l[4],
                        $l[5]['t']
                    ];
                }
            }

            return Excel::download(new ElaisParkingsExport($data,$bold), 'parkings'.$debut.' - '.$fin.'.xlsx');
                //dd($tables);
               // return view('/Admin/Rapports/cm-convoi')->with(compact('data','tds','debut','fin'));
            }else{
                return response()->json('Une erreur est survenue. Code : '. $exec->json()['error'],486);
            }
        }else{
            if($exec->json()['error']==1){
                $response = $this->connect();
                $sid = $response->json()['eid'];
                Session::updateOrCreate(['active'=>1],['active'=>0]);
                Session::create(['sid'=>$sid]);
                return back();
            }
            return response()->json('Une erreur est survenue lors de l\'execution du rapport. Code : '. $exec->json()['error'],486);
        }
    }

    public function hotelElaisWeekendExcel(Request $request){
        $reportResourceId = 23045518;
        $reportObjectId = 23045554;
        $sid = $this->getSession();
        $debut = $request->debut;
        $fin = $request->fin;
        $debut = Carbon::parse($debut);
        $from = $debut->timestamp;
        $fin = Carbon::parse($fin);
        $to = $fin->timestamp;
        $exec = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":'. $reportResourceId .',"reportTemplateId":2, "reportObjectId":'. $reportObjectId .',"reportObjectSecId":0, "interval":{ "from":'.$from.',"to":'.$to.',"flags":0}}&sid='.$sid);
        $isset = isset($exec->json()['error']);
        if(!$isset){
            $isset = isset($data['error']);
            if(!$isset){
            $tabs = $exec->json()['reportResult']['tables'];
            $tables=[];
            for($i=0;$i<count($tabs);$i++){
                $lines =$this->getRows($i,0,$tabs[$i]['rows'],$tabs[$i]['level'],$sid);
                $tables[$i]=[
                    'index'=>$i,
                    'level'=>$tabs[$i]['level'],
                    'label'=>$tabs[$i]['label'],
                    'headers'=>$tabs[$i]['header'],
                    'rows'=>$lines,
                ];
            }
            $data=[];
            $bold=[];
            $i = 4;
            //return response()->json($tables);
            foreach($tables[2]['rows'] as $row){
                $groupe = $row['c'];
                $vehicules = $row['r'];
                $bold[] = $i;
                //$i = $i + count($ls)+1;
                $data[]=[
                    $groupe[0],
                   Carbon::parse($groupe[1]['t']),
                    $groupe[2]['t'],
                    Carbon::parse($groupe[3]['t']),
                    $groupe[4]['t'],
                    $groupe[5],
                    $groupe[6],
                    $groupe[7],
                    $groupe[8]['t'],
                ];
                foreach($vehicules as $vehicule){
                    $vc = $vehicule['c'];
                    $vr = $vehicule['r'];
                    $data[]=[
                        $vc[0],
                       Carbon::parse($vc[1]['t']),
                        $vc[2]['t'],
                        Carbon::parse($vc[3]['t']),
                        $vc[4]['t'],
                        $vc[5],
                        $vc[6],
                        $vc[7],
                        $vc[8]['t'],
                    ];
                    //dd($vr);
                    foreach($vr as $vls){
                       // $vlc = $vls['c'];
                        $vl = $vls['c'];
                        $data[]=[
                            $vl[0],
                           Carbon::parse($vl[1]['t']),
                            $vl[2]['t'],
                            Carbon::parse($vl[3]['t']),
                            $vl[4]['t'],
                            $vl[5],
                            $vl[6],
                            $vl[7],
                            $vl[8]['t'],
                        ];
                    }
                }
            }

            return Excel::download(new ElaisWeekendExport($data,$bold), 'Conduite du weekend'.$debut.' - '.$fin.'.xlsx');
                //dd($tables);
               // return view('/Admin/Rapports/cm-convoi')->with(compact('data','tds','debut','fin'));
            }else{
                return response()->json('Une erreur est survenue. Code : '. $exec->json()['error'],486);
            }
        }else{
            if($exec->json()['error']==1){
                $response = $this->connect();
                $sid = $response->json()['eid'];
                Session::updateOrCreate(['active'=>1],['active'=>0]);
                Session::create(['sid'=>$sid]);
                return back();
            }
            return response()->json('Une erreur est survenue lors de l\'execution du rapport. Code : '. $exec->json()['error'],486);
        }
    }

    public function hotelElaisViolationsExcel(Request $request){
        $reportResourceId = 23045518;
        $reportObjectId = 23045554;
        $sid = $this->getSession();
        $debut = $request->debut;
        $fin = $request->fin;
        $debut = Carbon::parse($debut);
        $from = $debut->timestamp;
        $fin = Carbon::parse($fin);
        $to = $fin->timestamp;
        $exec = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":'. $reportResourceId .',"reportTemplateId":2, "reportObjectId":'. $reportObjectId .',"reportObjectSecId":0, "interval":{ "from":'.$from.',"to":'.$to.',"flags":0}}&sid='.$sid);
        $isset = isset($exec->json()['error']);
        if(!$isset){
            $isset = isset($data['error']);
            if(!$isset){
            $tabs = $exec->json()['reportResult']['tables'];
            $tables=[];
            for($i=0;$i<count($tabs);$i++){
                $lines =$this->getRows($i,0,$tabs[$i]['rows'],$tabs[$i]['level'],$sid);
                $tables[$i]=[
                    'index'=>$i,
                    'level'=>$tabs[$i]['level'],
                    'label'=>$tabs[$i]['label'],
                    'headers'=>$tabs[$i]['header'],
                    'rows'=>$lines,
                ];
            }
            $data=[];
            $bold=[];
            $i = 4;
            //return response()->json($tables);
            $lgs =$tables[3]['rows'];
            $this->getViolations($lgs);
            return response()->json($this->data);

            return Excel::download(new ElaisViolationsExport($this->data,$bold), 'violations'.$debut.' - '.$fin.'.xlsx');
                //dd($tables);
               // return view('/Admin/Rapports/cm-convoi')->with(compact('data','tds','debut','fin'));
            }else{
                return response()->json('Une erreur est survenue. Code : '. $exec->json()['error'],486);
            }
        }else{
            if($exec->json()['error']==1){
                $response = $this->connect();
                $sid = $response->json()['eid'];
                Session::updateOrCreate(['active'=>1],['active'=>0]);
                Session::create(['sid'=>$sid]);
                return back();
            }
            return response()->json('Une erreur est survenue lors de l\'execution du rapport. Code : '. $exec->json()['error'],486);
        }
    }

    public function hotelElaisEcoExcel(Request $request){
        $reportResourceId = 23045518;
        $reportObjectId = 23045554;
        $sid = $this->getSession();
        $debut = $request->debut;
        $fin = $request->fin;
        $debut = Carbon::parse($debut);
        $from = $debut->timestamp;
        $fin = Carbon::parse($fin);
        $to = $fin->timestamp;
        $exec = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":'. $reportResourceId .',"reportTemplateId":2, "reportObjectId":'. $reportObjectId .',"reportObjectSecId":0, "interval":{ "from":'.$from.',"to":'.$to.',"flags":0}}&sid='.$sid);
        $isset = isset($exec->json()['error']);
        if(!$isset){
            $isset = isset($data['error']);
            if(!$isset){
            $tabs = $exec->json()['reportResult']['tables'];
            $tables=[];
            for($i=0;$i<count($tabs);$i++){
                $lines =$this->getRows($i,0,$tabs[$i]['rows'],$tabs[$i]['level'],$sid);
                $tables[$i]=[
                    'index'=>$i,
                    'level'=>$tabs[$i]['level'],
                    'label'=>$tabs[$i]['label'],
                    'headers'=>$tabs[$i]['header'],
                    'rows'=>$lines,
                ];
            }
            $data=[];
            $bold=[];
            $i = 4;
           // return response()->json($tables);
            $lgs =$tables[4]['rows'];
            $this->getEco($lgs);
            //return response()->json($this->eco);

            return Excel::download(new ElaisEcoExport($this->eco,$bold), 'Eco Driving - '.$debut.' - '.$fin.'.xlsx');
                //dd($tables);
               // return view('/Admin/Rapports/cm-convoi')->with(compact('data','tds','debut','fin'));
            }else{
                return response()->json('Une erreur est survenue. Code : '. $exec->json()['error'],486);
            }
        }else{
            if($exec->json()['error']==1){
                $response = $this->connect();
                $sid = $response->json()['eid'];
                Session::updateOrCreate(['active'=>1],['active'=>0]);
                Session::create(['sid'=>$sid]);
                return back();
            }
            return response()->json('Une erreur est survenue lors de l\'execution du rapport. Code : '. $exec->json()['error'],486);
        }
    }

    public function hotelElaisNuitExcel(Request $request){
        $reportResourceId = 23045518;
        $reportObjectId = 23045554;
        $sid = $this->getSession();
        $debut = $request->debut;
        $fin = $request->fin;
        $debut = Carbon::parse($debut);
        $from = $debut->timestamp;
        $fin = Carbon::parse($fin);
        $to = $fin->timestamp;
        $exec = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":'. $reportResourceId .',"reportTemplateId":2, "reportObjectId":'. $reportObjectId .',"reportObjectSecId":0, "interval":{ "from":'.$from.',"to":'.$to.',"flags":0}}&sid='.$sid);
        $isset = isset($exec->json()['error']);
        if(!$isset){
            $isset = isset($data['error']);
            if(!$isset){
            $tabs = $exec->json()['reportResult']['tables'];
            $tables=[];
            for($i=0;$i<count($tabs);$i++){
                $lines =$this->getRows($i,0,$tabs[$i]['rows'],$tabs[$i]['level'],$sid);
                $tables[$i]=[
                    'index'=>$i,
                    'level'=>$tabs[$i]['level'],
                    'label'=>$tabs[$i]['label'],
                    'headers'=>$tabs[$i]['header'],
                    'rows'=>$lines,
                ];
            }
            $data=[];
            $bold=[];
            $i = 4;
            //return response()->json($tables);
            $lgs =$tables[5]['rows'];
            $this->getNuit($lgs);
           // return response()->json($this->nuit);

            return Excel::download(new ElaisNuitExport($this->nuit,$bold), 'Conduite de nuit - '.$debut.' - '.$fin.'.xlsx');
                //dd($tables);
               // return view('/Admin/Rapports/cm-convoi')->with(compact('data','tds','debut','fin'));
            }else{
                return response()->json('Une erreur est survenue. Code : '. $exec->json()['error'],486);
            }
        }else{
            if($exec->json()['error']==1){
                $response = $this->connect();
                $sid = $response->json()['eid'];
                Session::updateOrCreate(['active'=>1],['active'=>0]);
                Session::create(['sid'=>$sid]);
                return back();
            }
            return response()->json('Une erreur est survenue lors de l\'execution du rapport. Code : '. $exec->json()['error'],486);
        }
    }

    public function cmConvoiPdf(Request $request){
        $sid = $this->getSession();
        $debut = $request->debut;
        $fin = $request->fin;
        $debut = Carbon::parse($debut);
        $from = $debut->timestamp;
        $fin = Carbon::parse($fin);
        $to = $fin->timestamp;
        $exec = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":20564896,"reportTemplateId":3, "reportObjectId":20837054,"reportObjectSecId":0, "interval":{ "from":'.$from.',"to":'.$to.',"flags":0}}&sid='.$sid);
        $isset = isset($exec->json()['error']);
        if(!$isset){
            $rows = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":1,"config":{"type":"range", "data":{ "from":0, "to":9,"level":2 }}}&sid='.$sid);
            $data = $rows->json();
            $isset = isset($data['error']);
            $tds = [];
            if(!$isset){
                foreach($data as $dt){
                    if(is_array($dt)){
                        $c = $dt['c']; $rows = $dt['r'];
                        foreach($rows as $row){
                            if(is_array($row)){
                                $cl = $row['c'];
                                if(is_array($cl)){
                                $tds[] = [
                                    'immat'=>$cl[0],
                                    'time'=>is_array($cl[1])?Carbon::parse($cl[1]['t']):null,
                                    'description'=>is_array($cl[2])?$cl[2]['t']:'---'
                                ];
                                }
                            }
                        }
                    }
                }
                //dd($tds);
                $collect = collect($tds);
                $tds = $collect->groupBy('immat');
                //dd($tds);
                //PDF::setOptions(['orientation' => 'landscape']);
                $pdf = PDF::loadView('/Admin/Rapports/Pdf/cm-convoi', compact('data','tds','debut','fin'))->setPaper('a4', 'landscape');
                return $pdf->stream("rapport.pdf");
                //return view('/Admin/Rapports/Pdf/cm-convoi')->with(compact('data','tds','debut','fin'));
            }else{
                return response()->json('Une erreur est survenue. Code : '. $exec->json()['error'],486);
            }
        }else{
            if($exec->json()['error']==1){
                $response = $this->connect();
                $sid = $response->json()['eid'];
                Session::updateOrCreate(['active'=>1],['active'=>0]);
                Session::create(['sid'=>$sid]);
                return back();
            }
            return response()->json('Une erreur est survenue lors de l\'execution du rapport. Code : '. $exec->json()['error'],486);
        }
    }

    public function cmConvoiExcel(Request $request){
       // $sid = $this->getSession();
       $service = new WialonService();
        $session_data = $service->getSession();
        if(isset($session_data['error'])){
            //dd($session_data);
            return redirect('/admin/wialon_login');
        }else{
            $sid = $session_data['session'];
            $this->sid = $sid;
        }
        $debut = $request->debut;
        $fin = $request->fin;
        $debut = Carbon::parse($debut);
        $from = $debut->timestamp;
        $fin = Carbon::parse($fin);
        $to = $fin->timestamp;
        $exec = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":20564896,"reportTemplateId":3, "reportObjectId":20837054,"reportObjectSecId":0, "interval":{ "from":'.$from.',"to":'.$to.',"flags":0}}&sid='.$sid);
        $isset = isset($exec->json()['error']);
        if(!$isset){
            $rows = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":1,"config":{"type":"range", "data":{ "from":0, "to":9,"level":2 }}}&sid='.$sid);
            $data = $rows->json();
            $isset = isset($data['error']);
            $tds = [];
            if(!$isset){
                foreach($data as $dt){
                    if(is_array($dt)){
                        $c = $dt['c']; $rows = $dt['r'];
                        foreach($rows as $row){
                            if(is_array($row)){
                                $cl = $row['c'];
                                if(is_array($cl)){
                                $tds[] = [
                                    'immat'=>$cl[0],
                                    'time'=>is_array($cl[1])?Carbon::parse($cl[1]['t']):null,
                                    'description'=>is_array($cl[2])?$cl[2]['t']:'---'
                                ];
                                }
                            }
                        }
                    }
                }
                //dd($tds);
                $collect = collect($tds);
                $tds = $collect->groupBy('immat');
               // return Excel::download()
               $donnees = [];
               $bolds = [];
               $i = 4;
               foreach($tds as $k=>$v){
                $bolds[] = $i;
                $i = $i + count($v) + 1;
               }
                return Excel::download(new CmConvoiExport($tds,$bolds), 'cm-convoi'.$from.'.xlsx');
                //dd($tds);
                //PDF::setOptions(['orientation' => 'landscape']);
                //$pdf = PDF::loadView('/Admin/Rapports/Pdf/cm-convoi', compact('data','tds','debut','fin'))->setPaper('a4', 'landscape');
                //return $pdf->stream("rapport.pdf");
                //return view('/Admin/Rapports/Pdf/cm-convoi')->with(compact('data','tds','debut','fin'));
            }else{
                return response()->json('Une erreur est survenue. Code : '. $exec->json()['error'],486);
            }
        }else{
            if($exec->json()['error']==1){
                $response = $this->connect();
                $sid = $response->json()['eid'];
                Session::updateOrCreate(['active'=>1],['active'=>0]);
                Session::create(['sid'=>$sid]);
                return back();
            }
            return response()->json('Une erreur est survenue lors de l\'execution du rapport. Code : '. $exec->json()['error'],486);
        }
    }

    private function getRows($index,$from,$to,$level,$sessionId){
        $sid = $this->getSession();
        $rows = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":'. $index .',"config":{"type":"range", "data":{ "from":'. $from .', "to":'. $to .',"level":'. $level .' }}}&sid='.$sessionId);
        return $rows->json();
    }

    public function hotelElaisExcel(Request $request){
        $service = new WialonService();
        $session_data = $service->getSession();
        if(isset($session_data['error'])){
            //dd($session_data);
            return redirect('/admin/wialon_login');
        }else{
            $sid = $session_data['session'];
            $this->sid = $sid;
        }
        $reportResourceId = 23045518;
        $reportObjectId = 23045554;
        $this->getSession();
        $debut = $request->debut;
        $fin = $request->fin;
        $debut = Carbon::parse($debut);
        $from = $debut->timestamp;
        $fin = Carbon::parse($fin);
        $to = $fin->timestamp;
        $exec = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":'. $reportResourceId .',"reportTemplateId":2, "reportObjectId":'. $reportObjectId .',"reportObjectSecId":0, "interval":{ "from":'.$from.',"to":'.$to.',"flags":0}}&sid='.$this->sid);
        $isset = isset($exec->json()['error']);
        if(!$isset){
            //$isset = isset($data['error']);
            if(!$isset){
                $tabs = $exec->json()['reportResult']['tables'];
                //dd($tabs);
                $tables=[];
                $parkings = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":'. 1 .',"config":{"type":"range", "data":{ "from":'. '0' .', "to":'. $tabs[1]['rows'] .',"level":'. $tabs[1]['level'] .' }}}&sid='.$this->sid);
                $parcours = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":'. 0 .',"config":{"type":"range", "data":{ "from":'. '0' .', "to":'. $tabs[0]['rows'] .',"level":'. $tabs[0]['level'] .' }}}&sid='.$this->sid);
                $weekends = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":2,"config":{"type":"range", "data":{ "from":'. '0' .', "to":'. $tabs[2]['rows'] .',"level":'. $tabs[2]['level'] .' }}}&sid='.$this->sid);
                $violations = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":3,"config":{"type":"range","data":{"from":'. '0' .', "to":'. $tabs[3]['rows'] .',"level":'. $tabs[3]['level'] .' }}}&sid='.$this->sid);
                $eco = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":'. 4 .',"config":{"type":"range", "data":{ "from":'. '0' .', "to":'. $tabs[4]['rows'] .',"level":'. $tabs[4]['level'] .' }}}&sid='.$this->sid);
                $nuit = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":'. 5 .',"config":{"type":"range", "data":{ "from":'. '0' .', "to":'. $tabs[5]['rows'] .',"level":'. $tabs[5]['level'] .' }}}&sid='.$this->sid);
                //dd($rows->json());
               /* for($i=0;$i<count($tabs);$i++){
                    $lines =$this->getRows($i,0,$tabs[$i]['rows'],$tabs[$i]['level'],$this->sid);
                  // $lines =$this->getRows($i,$from,$to,$tabs[$i]['level'],$this->sid);
                    $tables[$i]=[
                        'index'=>$i,
                        'level'=>$tabs[$i]['level'],
                        'label'=>$tabs[$i]['label'],
                        'headers'=>$tabs[$i]['header'],
                        'rows'=>$lines,
                    ];
                }
                */
               // dd($tables);
               // $this->getParcours($tables[0]['rows']);
                $this->getParcours($parcours->json());
                $this->getParkings($parkings->json());
                $this->getWeekend($weekends->json());
                $this->getViolations($violations->json());
                $this->getEco($eco->json());
                $this->getNuit($nuit->json());
                $dbt = Carbon::parse($debut);
                $dt = date_format($dbt,'d-m-y');
                $fn = Carbon::parse($fin);
                $f = date_format($fn,'d-m-y');
                return (new ElaisExport($this->data))->download('HOTEL ELAIS_RAPPORT DE GROUPE '.$dt.' _ '.$f.'.xlsx');
            //return Excel::download(new ElaisExport($this->data), 'HOTEL ELAIS_RAPPORT DE GROUPE '.$dt.' - '.$f.'.xlsx');
            }
            else{
                return response()->json('Une erreur est survenue. Code : '. $exec->json()['error'],486);
            }
        }
        else{
            //dd($exec->json());
            if($exec->json()['error']==1){
                $response = $this->connect();
                //dd($response->body());
                $error = isset($response->json()['error']);
                if($error){
                    if($response->json()['error']==8){
                        return redirect('admin/wialon_login');
                    }
                }
                //dd($response->json());
                $sid = $response->json()['eid'];
                Session::updateOrCreate(['active'=>1],['active'=>0]);
                Session::create(['sid'=>$sid]);
                return back();
            }
            return response()->json('Une erreur est survenue lors de l\'execution du rapport. Code : '. $exec->json()['error'],486);
        }
    }

    public function sporafricExcel(Request $request){
        $service = new WialonService();
        $session_data = $service->getSession();
        if(isset($session_data['error'])){
            //dd($session_data);
            return redirect('/admin/wialon_login');
        }else{
            $sid = $session_data['session'];
            $this->sid = $sid;
        }
        $reportResourceId = 23045518;
        //$reportObjectId = 23045554;
        $this->getSession();
        $debut = $request->debut;
        $fin = $request->fin;
        $debut = Carbon::parse($debut);
        $from = $debut->timestamp;
        $fin = Carbon::parse($fin);
        $to = $fin->timestamp;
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
           $link = 'https://hst-api.wialon.com/wialon/ajax.html?svc=core/batch&params=['.$link.']&sid='.$sid;
           $items = Http::post($link);
           $units = $items->json();
         $data = [];
         $remplissages =[];
         foreach($units as $unit){
             $u = $unit['item']['id'];
             $tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":23100841,"reportTemplateId":1, "reportObjectId":'. $u .',"reportObjectSecId":0, "interval":{ "from":1640995200,"to":1643673599,"flags":0}}&sid='.$sid);
             $rows = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":0,"config":{"type":"range", "data":{ "from":0, "to":6,"level":3 }}}&sid='.$sid);
             //$data[$unit['item']['nm']] = $rows->json();
             $rows0 = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":0,"config":{"type":"range", "data":{ "from":0, "to":6,"level":3 }}}&sid='.$sid);
             $rows1 = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":1,"config":{"type":"range", "data":{ "from":0, "to":6,"level":3 }}}&sid='.$sid);
             $rows2 = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":2,"config":{"type":"range", "data":{ "from":0, "to":6,"level":5 }}}&sid='.$sid);
             $elt['name'] = $unit['item']['nm'];
             $elt['data']['consommation'] = $rows->json();
             $elt['data']['remplissage'] = $rows1->json();
             $data['data']['baisse'] = $rows2->json();
             $data[] = $elt;
             $remplissages[] = ['data'=>$rows1->json(),'name'=>$unit['item']['nm']];
         }
         return response()->json($remplissages);
         $this->data = $data;
        // return $data;
        // die();
        //$dbt = Carbon::parse($debut);
        //$dt = date_format($dbt,'d-m-y');
        //$fn = Carbon::parse($fin);
        //$f = date_format($fn,'d-m-y');
        return (new GroupByWeekExport($this->data))->download('Rapport suivi carburant SPORAFRIC.xlsx');

    }



    public function getGroupConso(Request $request){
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
        $unit_id = $request->unit_id;
        $debut = $request->debut;
        $fin = $request->fin;
        $debut = Carbon::parse($debut);
        $from = $debut->timestamp;
        $fin = Carbon::parse($fin);
        $to = $fin->timestamp;
        if($unit_id==0){
            $donnees=[];
            $id = 23100861;
            $post = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=core/search_item&params={"id":'. $id .',"flags":25}&sid='.$sid);
            $units = $post['item']['u'];
            //Ajout
            $link = collect($units)->reduce(function($carry,$u){
                return Str::length($carry)?$carry.',{"svc":"core/search_item","params":{"id":'.$u.',"flags":27}}':$carry.'{"svc":"core/search_item","params":{"id":'.$u.',"flags":27}}';
            });
            $link = 'https://hst-api.wialon.com/wialon/ajax.html?svc=core/batch&params=['.$link.']&sid='.$sid;
            $items = Http::post($link);
            $units = $items->json();
            //$item = $unit['item'];

            //Fin ajout
            foreach($units as $unt){
                $item = $unt['item'];
                $u = $item['id'];
                $tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":23100841,"reportTemplateId":4, "reportObjectId":'. $item['id'] .',"reportObjectSecId":0, "interval":{ "from":'. $from .',"to":'. $to .',"flags":0}}&sid='.$sid);
                $tabs = $tables['reportResult']['tables'];
               // dd($tabs);
                $ts = [];
                for($i=0;$i<count($tabs);$i++){
                    $elt['name'] = $tabs[$i]['name'];
                    $elt['index'] = $i;
                    $elt['label'] = $tabs[$i]['label'];
                    $elt['level'] = $tabs[$i]['level'];
                    $ts[] = $elt;
                }
                //dd($ts);
                foreach($ts as $elt){
                    $i = $elt['index'];
                    //return $i;
                    $label = explode(' ',$elt['label'])[0];
                    $rows = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":'. $i .',"config":{"type":"range", "data":{ "from":0, "to":6,"level":'. $elt['level'].' }}}&sid='.$sid);
                    $data[$item['id']][$label] = $rows->json()[0];
                }

                if(isset($data[$u]['Consommation'])){
                    $donnees[$u]['Consommation'] = $data[$u]['Consommation']['r'][0];
                    if(isset($data[$u]['Remplissages'])){
                        $remplissages = $data[$u]['Remplissages']['r'][0]['r'];
                        $rempl = [];
                        foreach($remplissages as $remplissage){
                            $c = $remplissage['c'];
                            if(isset($c[1]['t'])){
                                $rempl[] = ['time'=>$c[1]['t'],'value'=>$c[5]];
                            }
                            //$rempl[] = ['time'=>$c[1]['t'],'value'=>$c[5]];
                        }
                        $rempl = collect($rempl);
                        $donnees[$u]['Remplissages'] = $rempl->groupBy(function($item){
                            $ils = explode(' ',$item['time']);
                            return $ils[0];
                        });
                    }
                    if(isset($data[$u]['Baisses'])){
                        $baisses = $data[$u]['Baisses']['r'];
                        $bs = [];
                    // dd($baisses);
                        foreach($baisses as $baisse){
                            $c = $baisse['c'];
                            if(isset($c[1]['t'])){
                                $bs[] = ['time'=>$c[1]['t'],'value'=>$c[4]];
                            }
                        }
                        $bs = collect($bs);
                        $donnees[$u]['Baisses'] = $bs->groupBy(function($item){
                            $ils = explode(' ',$item['time']);
                            return $ils[0];
                        });
                    }
                    if(isset($data[$u]['Heures'])){
                        $heures = $data[$u]['Heures']['r'];
                        if(isset($heures[0]['r'])){
                            $hours = $heures[0]['r'];
                            $biem = [];
                            foreach($hours as $hour){
                                $c = $hour['c'];
                                if(isset($c[2]['t'])){
                                    $d = explode(' ',$c[2]['t'])[0];
                                    $v = DateTime::timeToSeconds($c[3]);

                                    if(isset($biem[$d])){
                                        $seconds = $biem[$d]['seconds'] + $v;
                                        $interval = DateTime::secondsToTime($seconds);
                                        $biem[$d] = ['seconds'=>$seconds,'interval'=>$interval];
                                    }else{
                                    $seconds = $v;
                                    $interval = DateTime::secondsToTime($seconds);
                                    $biem[$d] = ['seconds'=>$seconds,'interval'=>$interval];
                                    }
                                }
                            }
                            $donnees[$u]['Heures'] = $biem;
                        }
                    }
                    $donnees[$u]['group'] = 'Sporafric';
                    $donnees[$u]['unit'] = $item['nm'];


                }

            }

           // return $donnees;
            return (new GroupConsoByWeekExport($donnees))->download('rapport_conso_'. '_'.str_replace('/','_',$debut).'_'.str_replace('/','_',$fin).'.xlsx');
        }

       $tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":23100841,"reportTemplateId":4, "reportObjectId":'. $unit_id .',"reportObjectSecId":0, "interval":{ "from":'. $from .',"to":'. $to .',"flags":0}}&sid='.$sid);

     //dd($tables->json());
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
        //return $ts;
        foreach($ts as $elt){
            $i = $elt['index'];
            //return $i;
            $label = explode(' ',$elt['label'])[0];
            $rows = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":'. $i .',"config":{"type":"range", "data":{ "from":0, "to":6,"level":'. $elt['level'].' }}}&sid='.$sid);
            $data[$label] = $rows->json()[0];
        }
        //dd($data);
    //  return $data;
        $donnees=[];
        if(isset($data['Consommation'])){
            $donnees['Consommation'] = $data['Consommation']['r'][0];
            if(isset($data['Remplissages'])){
                $remplissages = $data['Remplissages']['r'][0]['r'];
                $rempl = [];
                foreach($remplissages as $remplissage){
                    $c = $remplissage['c'];
                    if(isset($c[1]['t'])){
                        $rempl[] = ['time'=>$c[1]['t'],'value'=>$c[5]];
                    }
                    //$rempl[] = ['time'=>$c[1]['t'],'value'=>$c[5]];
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
               // dd($baisses);
                foreach($baisses as $baisse){
                    $c = $baisse['c'];
                    if(isset($c[1]['t'])){
                        $bs[] = ['time'=>$c[1]['t'],'value'=>$c[4]];
                    }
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
                        if(isset($c[2]['t'])){
                            $d = explode(' ',$c[2]['t'])[0];
                            $v = DateTime::timeToSeconds($c[3]);

                            if(isset($biem[$d])){
                                $seconds = $biem[$d]['seconds'] + $v;
                                $interval = DateTime::secondsToTime($seconds);
                                $biem[$d] = ['seconds'=>$seconds,'interval'=>$interval];
                            }else{
                            $seconds = $v;
                            $interval = DateTime::secondsToTime($seconds);
                            $biem[$d] = ['seconds'=>$seconds,'interval'=>$interval];
                            }
                        }
                    }
                    $donnees['Heures'] = $biem;
                }
            }
            $donnees['group'] = $request->group_name;
            $donnees['unit'] = $request->unit_name;


        }
       return (new UnitConsoByWeekExport($donnees))->download($request->group_name.'_conso_'. $request->unit_name .'_'.str_replace('/','_',$debut).'_'.str_replace('/','_',$fin).'.xlsx');
       // return $donnees;
        $unit = $donnees;
        //return view('Rapports.Excel.Sporafric.unit_conso_by_week')->with(compact('unit'));

}

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Projet  $projet
     * @return \Illuminate\Http\Response
     */
	public function show($token)
	{
		//$projet = Creance::where('token',$token)->first();


		return view('/Consultant/Creances/show')->with(compact('projet'));
	}


}
