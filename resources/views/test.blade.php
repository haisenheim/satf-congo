<html>
    <head>
        <link rel="stylesheet" href="{{asset('css/adminlte.css')}}">
        <link rel="stylesheet" href="{{asset('css/style.css')}}">
        <style>
            table {
                border-collapse: collapse;
                }

                th,
                td {
                border: 1px solid #888;
                padding: 0.25em 0.5em;
            }
        </style>
    </head>
    <body>

            <table class="table table-bordered table-sm">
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
                        <td>-</td>
                    </tr>
                </tbody>
            </table>
                <table class="table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th></th>
                            <th >DATE</th>
                            <th>Niveau carburant (L) ds le réservoir à 00H00</th>
                            <th colspan="2">Complément de plein 1</th>
                            <th colspan="2">Complément de plein 2</th>
                            <th>TOTAL complément de plein</th>
                            <th colspan="2">Baisse Anormale de carburant</th>
                            <th>Niveau carburant (L) ds le réservoir à 23H59</th>
                            <th>Carburant consommé (L)</th>
                            <th>Heure de fonctionnement entre 00H00 et 23H59</th>
                            <th>Moyenne Carburant consommé (L/H)</th>
                        </tr>
                        <tr>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th>HEURE</th>
                            <th>QUANTITE</th>
                            <th>HEURE</th>
                            <th>QUANTITE</th>
                            <th></th>
                            <th>HEURE</th>
                            <th>QUANTITE</th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>

                    </thead>
                    <tbody>
                        @for($i=0;$i<6;$i++)

                            <tr>
                                <td rowspan="8">SEMAINE {{ $i }}</td>
                            </tr>
                            @for($j=0;$j<7;$j++)
                                <tr>
                                    <td>JOUR {{ $j }}</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            @endfor
                            <tr>
                                <td rowspan="3">TOTAL SEMAINE</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>x</td>
                                <td>x</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>475</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>x</td>
                                <td>x</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        @endfor

                        <tr>
                            <td rowspan="3">TOTAL PERIODE</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>x</td>
                            <td>x</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>475</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>{{ number_format(5 * 475,0,',','.') }}</td>
                            <td>{{ number_format(6 * 475,0,',','.') }}</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>


    </body>
</html>
