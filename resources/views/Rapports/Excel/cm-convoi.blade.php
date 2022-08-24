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
                        <td colspan="2">Rapport des Infractions</td>
                    </tr>
                </tbody>
            </table>
                <table>
                    <thead>
                        <tr>
                            <th>GROUPEMENT</th>
                            <th>HEURE</th>
                            <th>DESCRIPTION</th>
                            <th>Total </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tds as $k=>$v)
                                <tr>
                                    <th>{{$k}}</th>
                                    <td>-</td>
                                    <td>-</td>

                                    <td>{{ $v[0]['time']?count($v):0 }}</td>
                                </tr>
                                 @foreach ($v as $td)
                                 <tr>
                                  <td>{{ $k }}</td>
                                 <td>{{ $td['time']?date_format($td['time'],'d/m/Y H:i:s'):'-' }}</td>
                                 <td>{{ $td['description'] }}</td>
                                 <td>{{$td['time']? 1:'-' }}</td>
                                 </tr>
                                 @endforeach

                        @endforeach
                    </tbody>
                </table>


    </body>
</html>
