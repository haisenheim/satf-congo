<?php

namespace App\Http\Controllers\Client;

use App\Helpers\WialonService;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
//use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use \Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{

	public function index()
	{

        $id = Auth()->user()->client_id;
        $service = new WialonService();
        $session_data = $service->getSession();
        //$sid = WialonService::getCurrentSession();
       // dd($session_data);
        if(isset($session_data['error'])){
            //dd($session_data);
            return redirect('/client/wialon_login');
        }
        $sid = $session_data['session'];
        //dd($sid);

        $post = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=core/search_item&params={"id":'. $id .',"flags":25}&sid='.$sid);
        //dd($post->json());
        Session::put('client',$post->json()['item']['nm']);
        if(isset($post->json()['item'])){
            $us = $post['item']['u'];
            $link = collect($us)->reduce(function($carry,$u){
                return Str::length($carry)?$carry.',{"svc":"core/search_item","params":{"id":'.$u.',"flags":27}}':$carry.'{"svc":"core/search_item","params":{"id":'.$u.',"flags":27}}';
            });
            $sid = WialonService::getCurrentSession();
            $link = 'https://hst-api.wialon.com/wialon/ajax.html?svc=core/batch&params=['.$link.']&sid='.$sid;
            $items = Http::post($link);
            $units = $items->json();
            $group = $post->json()['item'];
            return view('Client/dashboard')->with(compact('group','units'));
        }
        else{
            return 'Une Erreur est survenue lors de l\'execution de la requete !!!';
        }

        //return view('Client/dashboard');
	}

    public function getUnits()
	{

        $id = Auth()->user()->client_id;
        $service = new WialonService();
        $session_data = $service->getSession();
        //$sid = WialonService::getCurrentSession();
       // dd($session_data);
        if(isset($session_data['error'])){
            //dd($session_data);
            return redirect('/client/wialon_login');
        }
        $sid = $session_data['session'];
        //dd($sid);

        $post = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=core/search_item&params={"id":'. $id .',"flags":25}&sid='.$sid);
        //dd($post->json());
        Session::put('client',$post->json()['item']['nm']);
        if(isset($post->json()['item'])){
            $us = $post['item']['u'];
            $link = collect($us)->reduce(function($carry,$u){
                return Str::length($carry)?$carry.',{"svc":"core/search_item","params":{"id":'.$u.',"flags":27}}':$carry.'{"svc":"core/search_item","params":{"id":'.$u.',"flags":27}}';
            });
            $sid = WialonService::getCurrentSession();
            $link = 'https://hst-api.wialon.com/wialon/ajax.html?svc=core/batch&params=['.$link.']&sid='.$sid;
            $items = Http::post($link);
            $units = $items->json();
            $group = $post->json()['item'];
            return view('Client/units')->with(compact('group','units'));
        }
        else{
            return 'Une Erreur est survenue lors de l\'execution de la requete !!!';
        }

        //return view('Client/dashboard');
	}

    public function getItemTest($id){
        //$id = Auth()->user()->client_id;
        $service = new WialonService();
        $session_data = $service->getSession();
        if(isset($session_data['error'])){
            return redirect('/client/wialon_login');
        }
        $sid = $session_data['session'];
        //$url = 'https://hst-api.wialon.com/wialon/ajax.html?svc=core/search_item&params={"id":'. $id .',"flags":1025}&sid='.$sid;
        $post = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=core/search_item&params={"id":'. $id .',"flags":1025}&sid='.$sid);
        //dd($url);
        //$temps = Carbon::now();
        //$debut = $temps->subMinutes(10)->timestamp;
        //$fin = $temps->timestamp;
        //dd($temps->subMinutes(5));
        //$clean_url= 'https://hst-api.wialon.com/wialon/ajax.html?svc=messages/unload&params={}';
        //$clean = Http::post($clean_url);
        //$msg_url= 'https://hst-api.wialon.com/wialon/ajax.html?svc=messages/load_interval&params={"itemId":'. $id .',"timeFrom":1642723256,"timeTo":1642806056,"flags":1,"flagsMask":65281,"loadCount":3}&sid='.$sid;
       //$msgs = Http::post($msg_url);
       $last_msg_url= 'https://hst-api.wialon.com/wialon/ajax.html?svc=unit/calc_last_message&params={"unitId":'. $id .',"flags":1}&sid='.$sid;
       $last_msg = Http::post($last_msg_url);
       $data = ['item'=>$post->json(),'last_msg'=>$last_msg->json()];
       dd($data);
       return response()->json($data);
    }

    public function getItem($id){
        //$id = Auth()->user()->client_id;
        $service = new WialonService();
        $session_data = $service->getSession();
        if(isset($session_data['error'])){
            return redirect('/client/wialon_login');
        }
        $sid = $session_data['session'];
        //$url = 'https://hst-api.wialon.com/wialon/ajax.html?svc=core/search_item&params={"id":'. $id .',"flags":1025}&sid='.$sid;
        $post = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=core/search_item&params={"id":'. $id .',"flags":1025}&sid='.$sid);
        //dd($url);
        //$temps = Carbon::now();
        //$debut = $temps->subMinutes(10)->timestamp;
        //$fin = $temps->timestamp;
        //dd($temps->subMinutes(5));
        //$clean_url= 'https://hst-api.wialon.com/wialon/ajax.html?svc=messages/unload&params={}';
        //$clean = Http::post($clean_url);
        //$msg_url= 'https://hst-api.wialon.com/wialon/ajax.html?svc=messages/load_interval&params={"itemId":'. $id .',"timeFrom":1642723256,"timeTo":1642806056,"flags":1,"flagsMask":65281,"loadCount":3}&sid='.$sid;
       //$msgs = Http::post($msg_url);
       $last_msg_url= 'https://hst-api.wialon.com/wialon/ajax.html?svc=unit/calc_last_message&params={"unitId":'. $id .',"flags":1}&sid='.$sid;
       $last_msg = Http::post($last_msg_url);
       $data = ['item'=>$post->json(),'last_msg'=>$last_msg->json()];
       return response()->json($data);
    }

    public function wialon(){
        return view('Client.wialon');
    }

    public function testLastParams($id){
        $service = new WialonService();
        $session_data = $service->getSession();
        if(isset($session_data['error'])){
            return response()->json($session_data,500);
        }
        $sid = $session_data['session'];
        $last_msg_url= 'https://hst-api.wialon.com/wialon/ajax.html?svc=unit/calc_last_message&params={"unitId":'. $id .',"flags":3}&sid='.$sid;
        $last_msg = Http::post($last_msg_url);
        //dd($last_msg->json());
        return ['response'=>$last_msg->json(), 'link'=>$last_msg_url];
    }

    public function getLastParams($id){
        $service = new WialonService();
        $session_data = $service->getSession();
        if(isset($session_data['error'])){
            return response()->json($session_data,500);
        }
        $sid = $session_data['session'];
        $last_msg_url= 'https://hst-api.wialon.com/wialon/ajax.html?svc=unit/calc_last_message&params={"unitId":'. $id .',"flags":1}&sid='.$sid;
        $last_msg = Http::post($last_msg_url);
        return response()->json($last_msg->json());
    }

    public function loadLastMessages($id){
        $service = new WialonService();
        $session_data = $service->getSession();
        if(isset($session_data['error'])){
            return response()->json($session_data,500);
        }
        $sid = $session_data['session'];
        $last_time = \Carbon\Carbon::now()->timestamp;
       // $last_msg_url= 'https://hst-api.wialon.com/wialon/ajax.html?svc=unit/calc_last_message&params={"unitId":'. $id .',"flags":1}&sid='.$sid;
       $last_msg_url = 'https://hst-api.wialon.com/wialon/ajax.html?svc=messages/load_last&params={"itemId":'. $id .',"loadCount":1,"lastCount":1,"lastTime":'. $last_time .',"flags":0,"flagsMask":0}&sid='.$sid;
       $last_msg = Http::post($last_msg_url);
        return response()->json($last_msg->json()['messages'][0]['p']);
    }

}
