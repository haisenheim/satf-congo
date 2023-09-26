<html>
    <head>
        <link rel="stylesheet" href="{{ asset('css/adminlte.css') }}">
    </head>
    <body>
                <table>
                    <thead>
                        <tr>
                            <td colspan="1">
                                <img src="{{public_path('img/satf_logo.jpg')}}" height="140" alt="">
                            </td>
                            <td >Rapport</td>
                            <td colspan="5">
                                <img src="{{public_path('img/regal_logo.png')}}" height="140" alt="">
                            </td>
                        </tr>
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
                                <td rowspan="{{ $unite['count'] }}">{{ $unite['total'][0] }}</td>
                                @foreach ($unite['zones'] as $zone)
                                <td rowspan="{{ $zone['count'] }}">{{ $zone['total'][0] }}</td>
                                    @foreach ($zone['jours'] as $jour)
                                        <td rowspan="{{ $jour['count'] }}">{{ $jour['total'][0] }}</td>
                                        @foreach ($jour['items'] as $date)
                                            <td>{{ $date['c'][2]['t'] }}</td>
                                            <td>{{ $date['c'][3]['t'] }}</td>
                                            <td>{{ $date['c'][4] }}</td>
                                            <td>{{ $date['c'][5] }}</td>
                                        @endforeach
                                    @endforeach
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>


    </body>
</html>
