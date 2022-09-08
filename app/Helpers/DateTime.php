<?php

namespace App\Helpers;

use Carbon\Carbon;

class DateTime{

    public static function timeToSeconds($string){
        //dd($string);
        $prts = explode(' jours ',$string);
        //dd($prts);
        if(count($prts)>1){
            $_h = explode(':',$prts[1]);
            $_j = $prts[0];
            $w_j = (int)$_j*24*3600;
            $w_h = (int)$_h[0]*3600 + (int)$_h[1]*60 + (int)$_h[2];
            $total = $w_h + $w_j;
        }else{
            $_h = explode(':',$prts[0]);
            $w_h = (int)$_h[0]*3600 + (int)$_h[1]*60 + (int)$_h[2];
            $total = $w_h;
        }
       // dd($total);
        return $total;
    }

    public static function secondsToTime($seconds){
        $ds = 3600*24;
        $days = intdiv($seconds, $ds);
        $seconds = $seconds % $ds;
        $hours = intdiv($seconds,3600);
        $seconds = $seconds % 3600;
        $minutes = intdiv($seconds,60);
        $seconds = $seconds % 60;
        $d = $days>0? $days.' jour(s) ':'';
        $h = $hours>9?$hours:'0'.$hours;
        $m = $minutes>9?$minutes:'0'.$minutes;
        $s = $seconds>9?$seconds:'0'.$seconds;
        return $d.' '.$h.':'.$m.':'.$s;
    }

    public static function convertToFr($date){
        return date_format($date,'d/m/Y H:i:s');
    }
}
