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
                        <td colspan="4">Rapport d'Eco Driving</td>
                    </tr>
                </tbody>
            </table>
                <table>
                    <thead>
                        <tr>
                            <th>GROUPEMENT</th>
                            <th>INFRACTION</th>
                            <th>EMPLACEMENT INITIAL</th>
                            <th>VALEUR</th>
                            <th>VITESSE MAXI</th>
                            <th>CLASSEMENT PAR INFRACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tds as $td)
                            <tr>
                                <td>{{ $td[0] }}</td>
                                <td>{{ $td[1] }}</td>
                                <td>{{ $td[2] }}</td>
                                <td>{{ $td[3] }}</td>
                                <td>{{ $td[4] }}</td>
                                <td>{{ $td[5] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>


    </body>
</html>
