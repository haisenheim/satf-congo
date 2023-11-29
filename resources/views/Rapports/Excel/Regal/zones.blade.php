<html>
    <head>
        <link rel="stylesheet" href="{{ asset('css/adminlte.min.css') }}">
    </head>
    <body>
        <table>
            <tr>
                <td colspan="1">
                    <img src="{{public_path('img/satf_logo.jpg')}}" height="140" alt="">
                </td>
                <td style="font-weight: 900; font-size:28px; margin: 2px auto;" colspan="5">Rapport des zones</td>
                <td colspan="6">
                    <img src="{{public_path('img/regal_logo.png')}}" height="140" alt="">
                </td>
            </tr>
        </table>
                <table class="table table-bordered table-sm table-striped">
                    <thead>
                        <tr>
                            <th>UNITE</th>
                            <th>ZONE</th>
                            <th>JOUR</th>
                            <th>Date et Heure d'entrée</th>
                            <th>Date et Heure de sortie</th>
                            <th>Temps Passé dans la Zone</th>
                            <th>Durée de stationnement</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($data['unites'] as $unite)
                            <tr>
                                <td rowspan="{{ $unite['count']+($unite['nbz']+$unite['nbj'])*2 +2 }}">{{ $unite['total'][0] }}</td>
                            </tr>
                            @foreach ($unite['zones'] as $zone)
                                <tr>
                                    <td rowspan="{{ $zone['count']+$zone['nbj']*2 +2 }}">{{ $zone['total'][0] }}</td>
                                </tr>
                                    @foreach ($zone['jours'] as $jour)
                                        <tr>
                                            <td rowspan="{{ $jour['count']+2 }}">{{ $jour['total'][0] }}</td>

                                        </tr>
                                            @foreach ($jour['items'] as $date)
                                                <tr>
                                                    <td>{{ is_array($date['c'][2])?$date['c'][2]['t']:'-' }}</td>
                                                    <td>{{ is_array($date['c'][3])?$date['c'][3]['t']:'-' }}</td>
                                                    <td>{{ $date['c'][4] }}</td>
                                                    <td>{{ $date['c'][5] }}</td>
                                                </tr>
                                             @endforeach
                                             <tr style="font-weight: 900">
                                                <td style="font-weight: 800; font-size: 13px" colspan="2">TOTAL</td>
                                                <td style="font-weight: 800; font-size: 13px; color:#F25800">{{ $jour['total'][4] }}</td>
                                                <td style="font-weight: 800; font-size: 13px; color:#F25800">{{ $jour['total'][5] }}</td>
                                            </tr>
                                    @endforeach
                                    <tr style="font-weight: 900">
                                        <td style="font-weight: 900; font-size: 14px" colspan="3">TOTAL ZONE</td>
                                        <td style="font-weight: 900; font-size: 14px; color:#008000">{{ $zone['total'][4] }}</td>
                                        <td style="font-weight: 900; font-size: 14px; color:#008000">{{ $zone['total'][5] }}</td>
                                    </tr>
                                @endforeach
                                <tr style="font-weight: 900">
                                    <td style="font-weight: 900; font-size: 16px" colspan="4">TOTAL VEHICULE</td>
                                    <td style="font-weight: 900; font-size: 16px; color:#FF3000">{{ $unite['total'][4] }}</td>
                                    <td style="font-weight: 900; font-size: 16px; color:#FF3000">{{ $unite['total'][5] }}</td>
                                </tr>
                        @endforeach
                    </tbody>
                </table>


    </body>
</html>
