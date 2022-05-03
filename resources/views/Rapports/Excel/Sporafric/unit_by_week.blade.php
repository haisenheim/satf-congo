<html>
    <head>

    </head>
    <body>

            <table>
                <tbody>
                    <tr>
                        <td colspan="2">
                            <img src="{{public_path('img/satf_logo.jpg')}}" height="240" alt="">
                        </td>
                        <td colspan="3"></td>
                    </tr>
                    <tr>
                        <td>Client : </td>
                        <td>SPORAFRIC</td>
                    </tr>
                    <tr>
                        <td>SITE : </td>
                        <td>{{ $unit['name']}}</td>
                    </tr>
                </tbody>
            </table>
                <table>
                    <thead>
                        <tr>
                            <th></th>
                            <th>DATE</th>
                            <th>Niveau carburant (L) ds le réservoir à 00H00</th>
                            <th>Complément de plein 1</th>
                            <th>Complément de plein 2</th>
                            <th>TOTAL complément de plein</th>
                            <th>Baisse Anormale de carburant</th>
                            <th>Niveau carburant (L) ds le réservoir à 23H59</th>
                            <th>Carburant consommé (L)</th>
                            <th>Heure de fonctionnement entre 00H00 et 23H59</th>
                            <th>Moyenne Carburant consommé (L/H)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($unit['data']['consommation'] as $week)
                            @if(isset($week['r']))
                            @foreach ($week['r'] as $day)
                                <tr>
                                    <td>{{ $week['c'][0] }}</td>
                                    <td>{{ $day['c'][1]['t'] }}</td>
                                    <td>{{ $day['c'][6] }}</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>{{ $day['c'][7] }}</td>
                                    <td>{{ $day['c'][5] }}</td>
                                    <td>{{ $day['c'][4] }}</td>
                                </tr>
                            @endforeach
                            @endif
                            <tr>
                                <td>TOTAL SEMAINE</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                            </tr>
                            <tr>
                                <td>TOTAL SEMAINE</td>
                                <td>475</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>


    </body>
</html>
