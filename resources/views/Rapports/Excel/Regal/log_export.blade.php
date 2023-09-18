<html>
    <head>

    </head>
    <body>

            <table>
                <tbody>
                    <tr>
                        <td colspan="3">
                            <img src="{{public_path('img/satf_logo.jpg')}}" height="240" alt="">
                        </td>
                        <td colspan="3" style="font-size: 28px" colspan="2">Rapport </td>
                        <td colspan="4">
                            <img src="{{public_path('img/regal_logo.png')}}" height="240" alt="">
                        </td>

                    </tr>
                </tbody>
            </table>
                <table>
                    <thead>
                        <tr>
                            @foreach ($data['headers'] as $header)
                               <th>{{ $header }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data['data']['rows'] as $row)
                        <tr>
                            <td>{{ $row['c'][0] }}</td>
                            <td>{{ $row['c'][1] }}</td>
                            <td>{{ isset($row['c'][2]['t'])?$row['c'][2]['t']:'-' }}</td>
                            <td>{{ $row['c'][3] }}</td>
                            <td>{{ isset($row['c'][4]['t'])?$row['c'][4]['t']:'-' }}</td>
                            <td>{{ $row['c'][5] }}</td>
                            <td>{{ isset($row['c'][6]['t'])?$row['c'][6]['t']:'-' }}</td>
                            <td>{{ $row['c'][7] }}</td>
                            <td>{{ $row['c'][8] }}</td>
                            <td>{{ $row['c'][9] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>


    </body>
</html>
