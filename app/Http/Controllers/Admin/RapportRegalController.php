<?php

namespace App\Http\Controllers\Admin;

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
        $exec = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":600304729,"reportTemplateId":1, "reportObjectId":600304732,"reportObjectSecId":0, "interval":{ "from":'. $from .',"to":'. $to .',"flags":0}}&sid='.$sid);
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
        $znrows = $tables[1]['rows'][0]['r'];
        $data = [];
        foreach($tables[0]['headers'] as $h){
            $data['headers'][] = $h;
        }
       // $zones = [];
        foreach($znrows as $row){
            $unites = [];
            $utotal = $row['c'];
            $urows = $row['r'];
            foreach($urows as $urow){
                $zones = [];
                $ztotal = $urow['c'];
                $zrows = $urow['r'];
            }
        }

        foreach($rows as $row){
            $data['data'] =
            [
                'total'=>$row['c'],
                'rows'=>$row['r']
            ];
        }
        return Excel::download(new LogExport($data), 'groupe_regal'.$from.'.xlsx');
    }





}
