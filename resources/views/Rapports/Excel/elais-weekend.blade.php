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
                        <td colspan="3">Rapport de Conduite le Week-End</td>
                    </tr>
                </tbody>
            </table>
                <table>
                    <thead>
                        <tr>
                            <th>GROUPEMENT</th>
                            <th>DEBUT</th>
                            <th>EMPLACEMENT INITIAL</th>
                            <th>FIN</th>
                            <th>LIEU D'ARRIVEE</th>
                            <th>DUREE</th>
                            <th>KILOMETRAGE</th>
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
