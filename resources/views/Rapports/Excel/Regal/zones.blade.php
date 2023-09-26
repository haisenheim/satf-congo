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
                            <td >Rapport</td>
                            <td colspan="5">
                                <img src="{{public_path('img/regal_logo.png')}}" height="140" alt="">
                            </td>
                        </tr>
                        <tr>
                            <th>GROUPEMENT</th>
                            <th>ZONE</th>
                            <th>Heure Entrée</th>
                            <th>Heure Sortie</th>
                            <th>Temps Passé dans la Zone</th>
                            <th>Durée de stationnement</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tds as $td)
                            <tr>
                            </tr>
                        @endforeach
                    </tbody>
                </table>


    </body>
</html>
