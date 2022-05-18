<?php

namespace App\Helpers;

class DateTime{

    public static function timeToSeconds($string){
        $parts = explode(':',$string);
        return (int)$parts[0]*3600 + (int)$parts[1]*60 + (int)$parts[2];
    }

    public static function secondsToTime($seconds){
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
}
