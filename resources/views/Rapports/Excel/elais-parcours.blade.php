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
                        <td colspan="3">Rapport des Parcours</td>
                    </tr>
                </tbody>
            </table>
                <table>
                    <thead>
                        <tr>
                            <th>GROUPEMENT</th>
                            <th>DEPART DE</th>
                            <th>TRAJET VERS</th>
                            <th>DEBUT</th>
                            <th>FIN</th>
                            <th>KILOMETRAGE</th>
                            <th>DUREE DU TRAJET</th>
                            <th>VITESSE MOYENNE</th>
                            <th>VITESSE MAXI</th>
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
                                <td>{{ $td[6] }}</td>
                                <td>{{ $td[7] }}</td>
                                <td>{{ $td[8] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>


    </body>
</html>
