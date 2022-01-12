<html>
    <head> 
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/adminlte.css">
    </head>
    <body>
        <!-- Define header and footer blocks before your content -->
        <header>
           <div class="container-header">

               <div>
                   <p>SATF-CONGO</p>
               </div>
               </div>
        </header>

        <footer>
            Copyright &copy; <?php echo date("Y");?> SAFT-CONGO
        </footer>

        <main>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-6">
                        <div class="card">
                            <div class="card-body">
                                <fieldset>
                                    <h4 class="text-bold">{{ $unite->client->name}}</h4>
                                    <h6>ADRESSE : {{ $unite->client->address }}</h6>
                                    <h6>TELEPHONE : {{ $unite->client->phone }}</h6>
                                    <h6>EMAIL : {{ $unite->client->email }}</h6>
                                </fieldset>
                                <fieldset>
                                    <h5 class="text-bold">{{ $unite->name }}</h5>
                                    <h6>Immatriculation : {{ $unite->immatriculation }}</h6>
                                </fieldset>
                                <div class="">
                                    <h5><span class="s"> MOIS : </span> <span class="text-bold">{{ $mois }}</span></h5>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
                <div class="">
                    <div class="">
                        <table class="table table-striped table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th rowspan="2" colspan="1">DATE</th>
                                    <th rowspan="2">DISTANCE PARCOURUE</th>
                                    <th rowspan="2">NIVEAU - 00H00</th>
                                    <th colspan="2">COMPL. 1</th>
                                    <th colspan="2">COMPL. 2</th>
                                    <th rowspan="2">TOTAL COMPL.</th>
                                    <th colspan="2">BAISSE ANORMALE</th>
                                    <th rowspan="2">NIVEAU - 23H59</th>
                                    <th rowspan="2">CONSO</th>
                                    <th rowspan="2">MOY. CONSO</th>
                                </tr>
                                <tr>
                                    <th>Heure</th>
                                    <th>Quantite</th>
                                    <th>Heure</th>
                                    <th>Quantite</th>
                                    <th>Heure</th>
                                    <th>Quantite</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php $kilo = 0  ?>
                                @foreach ($lignes as $k=>$vs )
                                    <?php
                                      /*  $kl = 99999999 ;
                                        $lgs = collect($vs)->where('tableau_id',1);
                                        foreach ($lgs as $lg) {
                                            # code...
                                            $kl = $lg->kilometrage<$k
                                        } */

                                    ?>


                                    <tr>
                                        <td>{{ $k }}</td>
                                        <td>{{ $kilo?$vs[0]->kilometrage - $kilo:'-' }}</td>
                                        <td>{{ $vs[0]->before_full }}</td>
                                        <td>{{ date_format($vs[0]->heure_full,'H:i') }}</td>
                                        <td>{{ $vs[0]->full }}</td>
                                        <td>-</td>
                                        <td>0</td>
                                        <td>{{ $vs[0]->full }}</td>
                                        <td>{{ isset($vs[1])?date_format($vs[1]->heure_chute,'H:i'):'-' }}</td>
                                        <td>{{ isset($vs[1])?$vs[1]->chute:'-' }}</td>
                                        <td>{{ $vs[0]->after_full }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                <?php $kilo = $vs[0]->kilometrage  ?>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
        </main>

    </body>
</html>
