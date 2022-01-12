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
                        <td colspan="4">Rapport des violations</td>
                    </tr>
                </tbody>
            </table>
                <table>
                    <thead>
                        <tr>
                            <th><span>&#8470;</span></th>
                            <th>GROUPEMENT</th>
                            <th>HEURE DE LA VIOLATION</th>
                            <th>HEURE DE RECEPTION</th>
                            <th>DESCRIPTION</th>
                            <th>TOTAL</th>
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
