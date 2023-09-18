<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ElaisEcoExport;
use App\Exports\ElaisExport;
use App\Exports\ElaisNuitExport;
use App\Exports\ElaisParkingsExport;
use App\Exports\ElaisViolationsExport;
use App\Exports\ElaisWeekendExport;
use App\Exports\LogExport;
use App\Exports\Regal\GlobalExport;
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


      public function index()
    {
        //
        return view('/Admin/Rapports/index');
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



    private function getParcours($rows){
        $this->data['parcours']['style']=[];
        $i = 4;
        //dd($rows);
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




    private function getRows($index,$from,$to,$level,$sessionId){
        $sid = $this->getSession();
        $rows = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":'. $index .',"config":{"type":"range", "data":{ "from":'. $from .', "to":'. $to .',"level":'. $level .' }}}&sid='.$sessionId);
        return $rows->json();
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
        $reportResourceId = 23045518;
        $reportObjectId = 23045554;
        $this->getSession();
        $debut = $request->debut;
        $fin = $request->fin;
        $debut = Carbon::parse($debut);
        $from = $debut->timestamp;
        $fin = Carbon::parse($fin);
        $to = $fin->timestamp;
       // $exec = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":'. $reportResourceId .',"reportTemplateId":2, "reportObjectId":'. $reportObjectId .',"reportObjectSecId":0, "interval":{ "from":'.$from.',"to":'.$to.',"flags":0}}&sid='.$this->sid);
      /*  $exec = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":600304729,"reportTemplateId":1, "reportObjectId":600304732,"reportObjectSecId":0, "interval":{ "from":1692345122,"to":1695023700,"flags":0}}&sid='.$sid);
       return $exec->json();
       $isset = isset($exec->json()['error']);
        if(!$isset){
            //$isset = isset($data['error']);
            if(!$isset){
                $tabs = $exec->json()['reportResult']['tables'];
                //dd($tabs[0]);
                $parcours = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":'. 0 .',"config":{"type":"range", "data":{ "from":'. '0' .', "to":'. $tabs[0]['rows'] .',"level":'. $tabs[0]['level'] .' }}}&sid='.$this->sid);
               // dd($parcours->json());
                $this->getParcours($parcours->json());
                $dbt = Carbon::parse($debut);
                $dt = date_format($dbt,'d-m-y');
                $fn = Carbon::parse($fin);
                $f = date_format($fn,'d-m-y');
                return (new GlobalExport($this->data))->download('REGAL_RAPPORT DE GROUPE '.$dt.' _ '.$f.'.xlsx');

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
        } */
        $exec = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":600304729,"reportTemplateId":1, "reportObjectId":600304732,"reportObjectSecId":0, "interval":{ "from":1692345122,"to":1695023700,"flags":0}}&sid='.$sid);
        $tabs = $exec->json()['reportResult']['tables'];
            $tables=[];
            for($i=0;$i<count($tabs);$i++){
                $lines = getRows($i,0,$tabs[$i]['rows'],$tabs[$i]['level'],$sid);

                $tables[$i]=[
                    'index'=>$i,
                    'level'=>$tabs[$i]['level'],
                    'label'=>$tabs[$i]['label'],
                    'headers'=>$tabs[$i]['header'],
                    'rows'=>$lines,
                ];
            }
           // $this->getParcours($parcours->json());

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
        return Excel::download(new LogExport($data), 'cm-convoi'.$from.'.xlsx');
    }





}
