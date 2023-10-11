<html>
    <head>

    </head>
    <body>

                <table>
                    <thead>
                        <tr>
                            <td colspan="1">
                                <img src="{{public_path('img/satf_logo.jpg')}}" height="140" alt="">
                            </td>
                            <td style="font-weight: 900; font-size:28px" colspan="4">Rapport des parcours</td>
                            <td colspan="6">
                                <img src="{{public_path('img/regal_logo.png')}}" height="140" alt="">
                            </td>
                        </tr>
                        <tr>
                            @foreach ($data['headers'] as $header)
                               <th>{{ $header }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="1">SYNTHESE</td>
                            <td>{{ $data['data']['total'][1] }}</td>
                            <td>{{ isset($data['data']['total'][2]['t'])?$data['data']['total'][2]['t']:'-' }}</td>
                            <td>{{ $data['data']['total'][3] }}</td>
                            <td>{{ isset($data['data']['total'][4]['t'])?$data['data']['total'][4]['t']:'-' }}</td>
                            <td>{{ $data['data']['total'][5] }}</td>
                            <td>{{ isset($data['data']['total'][6]['t'])?$data['data']['total'][6]['t']:'-' }}</td>
                            <td>{{ $data['data']['total'][7] }}</td>
                            <td>{{ $data['data']['total'][8] }}</td>
                            <td>{{ $data['data']['total'][9] }}</td>
                        </tr>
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
