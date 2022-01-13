<?php

use App\Models\Session;
use Illuminate\Support\Facades\Route;
use Carbon\Carbon;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//Route::get('/login','UserController@login')->name('login');
use Illuminate\Support\Facades\Http;
Route::get('/', function () {
	return view('auth/login');
});

Route::get('/ip', function () {
	dd(request());
});

Route::get('/test', function () {

    //$response = Http::get('http://example.com');
    $session = Session::where('active',1)->first();
    $now = Carbon::now();
    $sid = '';
    if($session){
        if(Carbon::parse($session->updated_at)->diffInMinutes($now)>4){
            $response = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=token/login&params={"token":"b73b4f82d8c8ef7087c80bf2b094fc2c9FA33550DC0CCDA507E0ECF4A32C76198B895EC3","fl":15}');
            $sid = $response->json()['eid'];
            Session::updateOrCreate(['active'=>1],['active'=>0]);
            Session::create(['sid'=>$sid]);
        }else{
            Session::updateOrCreate(['active'=>1],['updated_at'=>$now]);
            $sid = $session->sid;
        }
    }else{
        $response = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=token/login&params={"token":"b73b4f82d8c8ef7087c80bf2b094fc2c9FA33550DC0CCDA507E0ECF4A32C76198B895EC3","fl":15}');
        $sid = $response->json()['eid'];
        //Session::updateOrCreate(['active'=>1],['active',0]);
        Session::create(['sid'=>$sid]);
    }
    // ----> report : https://hst-api.wialon.com/wialon/ajax.html?svc=report%2Fexec_report&params=%7B%22reportResourceId%22%3A20564896%2C%22reportTemplateId%22%3A3%2C%20%22reportObjectId%22%3A20837054%2C%22reportObjectSecId%22%3A0%2C%20%22interval%22%3A%7B%20%22from%22%3A1357938000%2C%20%22to%22%3A1358715599%2C%20%22flags%22%3A0%20%7D%20%7D&sid=31e5b49c482a9e9cd7f81776b8628808
    //dd($sid);
   // $rows = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report%2Fselect_result_rows&params={"tableIndex":1,"config":{"type":"range", "data":{ "from":0, "to":9,"level":2 }}}&sid=31eb77591548e88c146780b00accaf75');
    //$rsp = $rows->json();
   // return response()->json($rsp);
    //dd(!$rows->json()['error']);
    // $clear_session = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/cleanup_result&params={}&sid='.$sid);
   //$tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/get_report_tables&params={}&sid='.$sid);
    //$tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=core/search_items&params={"spec":{"itemsType":"avl_resource","propName":"sys_name","propValueMask":"*","sortType":"sys_name"},"force":1,"flags":25,"from":0,"to":0}&sid='.$sid);
    //$tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/get_report_data&params={"itemId":23045518,"col":[1,2]}&sid='.$sid);
    $tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/exec_report&params={"reportResourceId":23045518,"reportTemplateId":2, "reportObjectId":23045554,"reportObjectSecId":0, "interval":{ "from":1639703605,"to":1639782805,"flags":0}}&sid='.$sid);
    //$rows = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/select_result_rows&params={"tableIndex":1,"config":{"type":"range", "data":{ "from":0, "to":9,"level":2 }}}&sid='.$sid);
   // dd($rows->json());
    // $post = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=core/batch&params=[{"svc":"core/search_item","params":{"id":23752993,"flags":1025}},{"svc":"core/search_item","params":{"id":23753002,"flags":1025}},{"svc":"core/search_item","params":{"id":23979299,"flags":1025}}]&sid='.$sid);

    //$tbls = $post->json();
    //$data = [];
    //$tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=report/get_report_data&params={"itemId":20564896,"col":[1,2,3]}&sid='.$sid);
    /* foreach($tbls as $tbl){
        if($tbl['ct'] == 'avl_unit'){
            echo '---------------------------------------------------------';
            echo ' |  id : ' .$tbl['id'] . ' - name : '.$tbl['n']. '- type : '.$tbl['ct'] . '  |  '.PHP_EOL;
            echo '---------------------------------------------------------';
        }
    } */

    //$tables = Http::post('https://hst-api.wialon.com/wialon/ajax.html?svc=core/search_items&params={"spec":{"itemsType":"avl_resource","propName":"sys_name","propValueMask":"*","sortType":"sys_name"},"force":1,"flags":25,"from":0,"to":0}&sid='.$sid);

   return response()->json($tables->json());



    //dd($tables->json());
    //dd($clear_session->json()['error']==0);
});

Route::get('units/groups/','UnitController@getGroups');

Route::get('number/test',function(){
    $v = "4";
    if(is_numeric($v)){
        $int = (int)$v;
        $float = (float)$v;
        $rst = $float - $int;
        return response()->json($rst==0);
    }
    return response()->json("->faux");
});



//Auth::routes();
Route::get('/logout', 'Auth\LoginController@logout')->name('logout');
Route::get('/home', 'HomeController@index')->name('home');
Route::get('/wialon_login', 'Auth\LoginController@wialon')->name('wialon_login');

Route::prefix('admin')
    ->namespace('Admin')
    ->middleware(['auth','admin'])
    ->name('admin.')
    ->group(function(){
        Route::get('/dashboard','DashboardController');
        Route::get('/wialon_login', 'DashboardController@wialon');
        Route::get('/save-token', 'DashboardController@saveToken');
        Route::resource('/unites', 'UniteController');
        Route::post('/unite/data','UniteController@loadData');
        Route::get('/unite/data/','UniteController@getData');
        Route::resource('/clients', 'ClientController');
        Route::post('/client/add/unit','ClientController@addUnite');
        Route::get('/categories', 'UniteController@getCategories');
        Route::get('/rapports', 'RapportController@index');
        Route::get('/compte', 'CompteController@index');
        Route::post('/comptes', 'CompteController@store');
        Route::get('/compte/enable/{id}', 'CompteController@enable');
        Route::get('/compte/disable/{id}', 'CompteController@disable');
        Route::get('units/groups','UnitController@getGroups');
        Route::get('group/{id}','UnitController@getGroup');
        Route::post('report/cm-convoi','RapportController@cmConvoi');
        Route::post('report/hotel-elais','RapportController@hotelElaisExcel');
        Route::get('/report/pdf/cm-convoi','RapportController@cmConvoiPdf');
        Route::get('/report/pdf/hotel-elai','RapportController@hotelElaisPdf');
        Route::get('/report/excel/cm-convoi','RapportController@cmConvoiExcel');
        Route::get('/report/excel/hotel-elais','RapportController@hotelElaisExcel');

        Route::get('/report/excel/hotel-elais-parcours','RapportController@hotelElaisParcoursExcel');
        Route::get('/report/excel/hotel-elais-parkings','RapportController@hotelElaisParkingsExcel');
        Route::get('/report/excel/hotel-elais-week-end','RapportController@hotelElaisWeekendExcel');
        Route::get('/report/excel/hotel-elais-violations','RapportController@hotelElaisViolationsExcel');
        Route::get('/report/excel/hotel-elais-eco','RapportController@hotelElaisEcoExcel');
        Route::get('/report/excel/hotel-elais-nuit','RapportController@hotelElaisNuitExcel');
    });



Route::prefix('marchand')
    ->namespace('Marchand')
    ->middleware(['auth','marchand'])
    ->name('marchand.')
    ->group(function(){
        Route::get('/dashboard','DashboardController');
        Route::get('/articles', 'ArticleController@index');
        Route::get('/articles/list', 'ArticleController@getAll');
        Route::get('/categories', 'ArticleController@getCategories');
        Route::get('/category/{id}', 'ArticleController@getCategory');
        Route::get('/articles/categories', 'ArticleController@showCategories');
        Route::get('/promos', 'ArticleController@getPromotions');
        Route::get('/promo/enable/{token}', 'ArticleController@enablePromo');
        Route::get('/promo/disable/{token}', 'ArticleController@disablePromo');
        Route::post('/promo/save', 'ArticleController@savePromo');
        Route::get('/promo/add/{id}', 'ArticleController@storePromotion');


        Route::get('/commandes', 'CommandeController@index');
        Route::get('/commandes/{token}', 'CommandeController@show');

        Route::get('/clients', 'ClientController@index');
        Route::get('/fidelite', 'FideliteController@index');
        Route::get('/ventes', 'VenteController@index');
        Route::get('/litiges', 'LitigeController@index');
        Route::get('/rapports', 'RapportController@index');
        Route::get('/compte', 'CompteController@index');
        Route::get('/compte/enable/{token}', 'CompteController@enable');
        Route::get('/compte/disable/{token}', 'CompteController@disable');
        Route::post('/comptes', 'CompteController@store');
        Route::get('/rayon/{token}', 'ArticleController@getRayon');
        Route::get('/sous-rayon/{token}', 'ArticleController@getSousRayon');

        Route::post('/category', 'ArticleController@saveCategory');
        Route::post('/category/update', 'ArticleController@updateCategory');
        Route::post('/update/article', 'ArticleController@updateArticle');

        Route::get('/categories/grid', 'ArticleController@showGridCategories');
        Route::get('/article/{sku}','ArticleController@show');
        Route::get('/article/publish/{id}/{val}','ArticleController@publish');

        Route::post('/sous-rayon', 'ArticleController@saveSousRayon');
        Route::post('/article/save', 'ArticleController@save');

        Route::post('/category/import', 'ArticleController@importIntoCategory');

        Route::post('/import-into-rayon', 'ArticleController@importIntoRayon');
        Route::post('/import-into-sous-rayon', 'ArticleController@importIntoSousRayon');
    });




Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
