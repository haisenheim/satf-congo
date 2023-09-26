<html>
    <head>
        <link rel="stylesheet" href="{{ asset('css/adminlte.css') }}">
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
                        @foreach ($data['unites'] as $unite)
                            <?php
                                $uname =  $unite['total'][0];
                                $nb = count($zones);
                            ?>
                            <tr>
                                <td>{{ $unite['total'][0] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>


    </body>
</html>
