<?php

namespace App\Http\Controllers\Client;

use App\Helpers\WialonService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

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
        //return view('Admin/Units/group')->with(compact('group','units','users'));
	}

    public function wialon(){
        return view('Client.wialon');
    }

}
