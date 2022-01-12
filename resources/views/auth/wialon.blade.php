<!doctype html>
<html lang="en">

    <head>
        <meta charset="utf-8" />
        <title>SATF REPORT Manager</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="SATF Report Manager By Alliages Technologies" name="description" />
        <meta content="SATF Report Manager" name="Clement ESSOMBA" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ asset('img/satf_logo.jpg') }}">

        <link rel="stylesheet" href="{{asset('css/adminlte.css')}}">
        <link rel="stylesheet" href="{{asset('css/style.css')}}">
        <style>
            body{
                background: #f9faf9;
                /* background: linear-gradient(to right, #5bbdd6,#FFFFFF,#5bbdd6); */
            }

        </style>

    </head>

    <body class="">

        <div class="account-pages my-5 pt-1">
            <div onload="getToken()" class="container">

                <!-- end row -->

                <div class="row justify-content-center">
                    <div class="col-lg-5">
                        <div class="" style="background: transparent; border: none">
                            <div class="card-body p-4">
                                 <div class="text-center mb-5">
                                    <a href="/" class="logo"><img src="{{ asset('img/satf_logo.jpg') }}" style="border-radius: 50%" height="120" alt="logo"></a>
                                    <h5 class="font-size-24 font-bold mb-4 text-custom" style="margin-top:20px; font-weight: 900; color:#41439d">REPORT MANAGER</h5>
                                </div>

                                <div class="p-2">


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end row -->
            </div>
        </div>
        <!-- end Account pages -->
        <div style="position: fixed; bottom: 20px; height: 90px; width: 100%; text-align: center;">
           <span style="color: #cc6600; font-style:italic">By</span>
           <img src="<?= asset('img/logo-alt.png') ?>" height="90" alt=""/>
        </div>
        <script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
    <script>
        window.addEventListener('load', getToken, false )
            // Wialon site dns
                var dns = "https://tracking.satf-congo.com";
                // Main function
                function getToken() {
                    // construct login page URL
                    var url = dns + "/login.html"; // your site DNS + "/login.html"
                    url += "?client_id=" + "App";	// your application name
                    url += "&access_type=" + 0x100;	// access level, 0x100 = "Online tracking only"
                    url += "&activation_time=" + 0;	// activation time, 0 = immediately; you can pass any UNIX time value
                    url += "&duration=" + 604800;	// duration, 604800 = one week in seconds
                    url += "&flags=" + 0x1;			// options, 0x1 = add username in response

                    url += "&redirect_uri=" + dns + "/post_token.html"; // if login succeed - redirect to this page

                    // listen message with token from login page window
                    window.addEventListener("message", tokenRecieved);

                    // finally, open login page in new window
                   // window.open(url, "_blank", "width=760, height=500, top=300, left=500");
                   window.open(url);
                }

// Help function
function tokenRecieved(e) {
    // get message from login window
    var msg = e.data;
    if (typeof msg == "string" && msg.indexOf("access_token=") >= 0) {
        // get token
       	var token = msg.replace("access_token=", "");
           console.log(token);
           $.ajax({
               url:'/admin/save-token',
               type:'get',
               dataType:'json',
               data:{token:token},
               success:function(data){
                   window.location.replace('dashboard');
               },
               error:function(){
                   alert("Erreur d'authentif");
               }
           })
        // now we can use token, e.g show it on page
       // document.getElementById("token").innerHTML = token;
        //document.getElementById("login").setAttribute("disabled", "");
      //  document.getElementById("logout").removeAttribute("disabled");

        // or login to wialon using our token
        //wialon.core.Session.getInstance().initSession("https://hst-api.wialon.com");

        /* wialon.core.Session.getInstance().loginToken(token, "", function(code) {
            if (code)
                return;
            var user = wialon.core.Session.getInstance().getCurrUser().getName();
            alert("Authorized as " + user);
        }); */

        // remove "message" event listener
        window.removeEventListener("message", tokenRecieved);
    }
}

        </script>
    </body>
</html>
