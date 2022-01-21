<?php
/**
 * Created by PhpStorm.
 * User: owner
 * Date: 07-Dec-19
 * Time: 11:31 PM
 */
namespace App\Helpers;

use App\Models\Parametre;
use App\Models\Session;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Redirect;

class  WialonService {

    private function getToken(){
        $param = Parametre::find(1);
        return $param->token;
    }

    public static function appToken(){
        $param = Parametre::find(1);
        return $param->token;
    }

    private function connect(){
        $response = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=token/login&params={"token":"'. $this->getToken() .'","fl":15}');
        return $response;
    }

    public static function initConnection(){
        $response = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=token/login&params={"token":"'. self::appToken() .'","fl":15}');
        //dd($response->json());
        if(isset($response->json()['error'])){
            if($response->json()['error']==8){
                return response()
                    ->header('Content-Type', 'text/html')
                    ->view('auth.wialon');
                //new RedirectResponse()
                //return Redirect::route('wialon_login');
                //dd($response->json());
                //return redirect()->route('wialon_login');
                //return redirect('/index');
            }
        }
        return $response;
    }

    public static function getCurrentSession(){
        $session = Session::where('active',1)->first();
        $now = Carbon::now();
        $sid = '';
        //dd($session);
        if($session){
            if(Carbon::parse($session->updated_at)->diffInMinutes($now)>4){
                $response = self::initConnection();
               //dd($response->json());
                if(isset($response->json()['error'])){
                    if($response->json()['error']==8){
                       //dd("Erreur d'authentification");
                       self::redirect();
                    }
                    else{
                        self::redirect();
                    }
                }
                else{
                    $sid = $response->json()['eid'];
                    Session::updateOrCreate(['active'=>1],['active'=>0]);
                    Session::create(['sid'=>$sid]);
               }
            }else{
                Session::updateOrCreate(['active'=>1],['updated_at'=>$now]);
                $sid = $session->sid;
            }
        }else{
            $response = self::initConnection();
            $sid = $response->json()['eid'];
            Session::create(['sid'=>$sid]);
        }

       // dd('ici');

        return $sid;
    }

    public function getSession(){
        $session = Session::where('active',1)->first();
        $now = Carbon::now();
        $sid = '';
        $data = [];
        if($session){
            if(Carbon::parse($session->updated_at)->diffInMinutes($now)>4){
                $response = $this->connect();
               //dd($response);
               if(isset($response->json()['error'])){
                    if($response->json()['error']==8){
                       //dd("Erreur d'authentification");
                        //return redirect('admin/wialon_login');
                        //$data=['error'=>8];
                    }else{
                        //return redirect('admin/wialon_login');

                    }
                    $data = $response->json();
                    //dd($data);
               }else{
                $sid = $response->json()['eid'];
                Session::updateOrCreate(['active'=>1],['active'=>0]);
                Session::create(['sid'=>$sid]);
                $data = ['session'=>$sid];
               }
            }else{
                Session::updateOrCreate(['active'=>1],['updated_at'=>$now]);
                $sid = $session->sid;
                $data = ['session'=>$sid];
            }
        }else{
            $response = $this->connect();
            $sid = $response->json()['eid'];
            Session::create(['sid'=>$sid]);
            $data = ['session'=>$sid];
        }

        return $data;
        //dd($this->sid);
      }


    public static function redirect(){
        $response = self::initConnection();
        if(isset($response->json()['error'])){
            if($response->json()['error']==8){
                return redirect('wialon_login');
            }
        }
        $sid = $response->json()['eid'];
        Session::updateOrCreate(['active'=>1],['active'=>0]);
        Session::create(['sid'=>$sid]);
        return back();
    }

}
