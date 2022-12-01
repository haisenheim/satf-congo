<html>
    <head>
        <link rel="stylesheet" href="{{asset('css/adminlte.css')}}">
        <link rel="stylesheet" href="{{asset('css/style.css')}}">
    </head>
    <body>

            <table class="table table-bordered table-sm">
                <tbody>
                    <tr>
                        <td colspan="2">
                            <img src="{{public_path('img/satf_logo.jpg')}}" height="240" alt="">
                        </td>
                    </tr>
                    <tr>
                        <th>Client : </th>
                        <th>{{ $unit['group'] }}</th>
                    </tr>
                    <tr>
                        <th>SITE : </th>
                        <th>{{ $unit['unit'] }}</th>
                    </tr>
                </tbody>
            </table>
                <table class="table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th></th>
                            <th>DATE</th>
                            <th>Niveau carburant (L) ds le réservoir à 00H00</th>
                            <th colspan="2">Complément de plein 1</th>
                            <th colspan="2">Complément de plein 2</th>
                            <th>TOTAL complément de plein</th>
                            <th colspan="2">Baisse Anormale de carburant</th>
                            <th>Niveau carburant (L) ds le réservoir à 23H59</th>
                            <th>Carburant consommé (L)</th>
                            <th>Heure de fonctionnement entre 00H00 et 23H59</th>
                            <th>Moyenne Carburant consommé (L/H)</th>
                        </tr>
                        <tr>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th>HEURE</th>
                            <th>QUANTITE</th>
                            <th>HEURE</th>
                            <th>QUANTITE</th>
                            <th></th>
                            <th>HEURE</th>
                            <th>QUANTITE</th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>

                    </thead>
                    <tbody>
                        @php
                            $somrempli_all = 0;
                            $sombaisse_all = 0;
                            $somconso_all = 0;
                            $ths_all = 0;
                        @endphp
                        @foreach ($unit['Consommation']['r'] as $week)
                            @php
                                $somrempli = 0;
                                $sombaisse = 0;
                                $somconso = 0;
                                $ths = 0;
                            @endphp
                            @if(isset($week['r']))
                            @foreach ($week['r'] as $day)

                                @php
                                    $d = isset($day['c'][1]['t'])?explode(' ',$day['c'][1]['t'])[0]:'';
                                    $df = isset($day['c'][1]['t'])?Carbon\Carbon::createFromFormat('Y-m-d',$d)->format('d/m/Y'):'';
                                    $hi = isset($unit['Heures'][$d])?$unit['Heures'][$d]['interval']:0;
                                    $hs = isset($unit['Heures'][$d])?$unit['Heures'][$d]['seconds']:0;
                                    $conso = explode(' L',$day['c'][5])[0];
                                    $avg_conso = $hs>0? round($conso/($hs/3600),2):0;

                                    if(isset($unit['Remplissages'])){
                                        $rmp1 = 0;
                                        $rmp2 = 0;
                                        $srmp = 0;
                                        if(isset($unit['Remplissages'][$d])){
                                            foreach ($unit['Remplissages'][$d] as $k) {
                                               // dd($k);
                                                $srmp = $srmp + explode(' L',$k['value'])[0];
                                                $somrempli = $somrempli + explode(' L',$k['value'])[0];
                                                $somrempli_all = $somrempli_all + explode(' L',$k['value'])[0];
                                            }
                                        }
                                    }
                                    if(isset($unit['Baisses'])){
                                        if(isset($unit['Baisses'][$d])){
                                            foreach ($unit['Baisses'][$d] as $k) {
                                                $sombaisse = $sombaisse + explode(' L',$k['value'])[0];
                                                $sombaisse_all = $sombaisse_all + explode(' L',$k['value'])[0];
                                            }
                                        }
                                    }
                                    $somconso = $somconso + $conso;
                                    $somconso_all = $somconso_all + $conso;
                                    $ths = $ths + $hs;
                                    $ths_all = $ths_all + $hs;
                                @endphp
                                <tr>
                                    <td>{{ $week['c'][0] }}</td>
                                    <td>{{ $df }}</td>
                                    <td>{{ $day['c'][6] }}</td>
                                    <td>{{ isset($unit['Remplissages'][$d])?date_format(Carbon\Carbon::parse($unit['Remplissages'][$d][0]['time']),'H:i:s'):'-' }}</td>
                                    <td>{{ isset($unit['Remplissages'][$d])?$unit['Remplissages'][$d][0]['value']:'-' }}</td>
                                    <td>{{ isset($unit['Remplissages'][$d])?isset($unit['Remplissages'][$d][1])?date_format(Carbon\Carbon::parse($unit['Remplissages'][$d][1]['time']),'H:i:s'):'-':'-' }}</td>
                                    <td>{{ isset($unit['Remplissages'][$d])?isset($unit['Remplissages'][$d][1])?$unit['Remplissages'][$d][1]['value']:'-':'-' }}</td>
                                    <td>{{ $srmp }}</td>
                                    <td>{{ isset($unit['Baisses'][$d])?date_format(Carbon\Carbon::parse($unit['Baisses'][$d][0]['time']),'H:i:s'):'-' }}</td>
                                    <td>{{ isset($unit['Baisses'][$d])?$unit['Baisses'][$d][0]['value']:'-' }}</td>
                                    <td>{{ $day['c'][7] }}</td>
                                    <td>{{ $conso }}</td>
                                    <td>{{ $hi }}</td>
                                    <td>{{ $avg_conso }}</td>
                                </tr>
                            @endforeach
                            @endif

                            <tr>
                                <td>TOTAL SEMAINE</td>
                                <td></td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td></td>
                                <td></td>
                                <th style="background: rgb(150, 247, 163)">{{$somrempli}} L</th>
                                <td></td>
                                <th style="background: rgb(250, 142, 142)">{{ $sombaisse }} L</th>
                                <td>-</td>
                                <td>{{ number_format($somconso,1,',','.') }}</td>
                                <td>{{ App\Helpers\DateTime::secondsToTime($ths) }}</td>
                                <td>{{ $ths?number_format($somconso/($ths/3600),1,',','.'):'-' }}</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>475 XAF</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td></td>
                                <td></td>
                                <td>{{ number_format($somrempli * 475,0,',','.') }} XAF</td>
                                <td></td>
                                <td>{{ number_format($sombaisse * 475,0,',','.') }} XAF</td>
                                <td>-</td>
                                <td>{{ number_format($somconso * 475,0,',','.') }} XAF</td>
                                <td>-</td>
                                <td>-</td>
                            </tr>
                        @endforeach

                        <tr>
                            <td>TOTAL PERIODE</td>
                            <td></td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td></td>
                            <td></td>
                            <td>{{$somrempli_all}} L</td>
                            <td></td>
                            <td>{{$sombaisse_all}} L</td>
                            <td>-</td>
                            <td>{{ number_format($somconso_all,1,',','.') }}</td>
                            <td>{{ App\Helpers\DateTime::secondsToTime($ths_all) }}</td>
                            <td>{{ $ths_all?number_format($somconso_all/($ths_all/3600),1,',','.'):'-' }}</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>475 XAF</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td></td>
                            <td></td>
                            <th>{{ number_format($somrempli_all * 475,0,',','.') }} XAF</th>
                            <td></td>
                            <th>{{ number_format($sombaisse_all * 475,0,',','.') }} XAF</th>
                            <td>-</td>
                            <td>{{ number_format($somconso_all * 475,0,',','.') }} XAF</td>
                            <td>-</td>
                            <td>-</td>
                        </tr>
                    </tbody>
                </table>


    </body>
</html>
