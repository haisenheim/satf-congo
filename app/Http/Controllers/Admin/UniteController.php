<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\ImportFullfill;
use App\Imports\ImportReport;
use App\Models\Category;
use App\Models\Line;
use App\Models\Moi;
use App\Models\Unite;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class UniteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $unites = Unite::all();
        return view('/Admin/Unites/index')->with(compact('unites'));
    }






    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Projet  $projet
     * @return \Illuminate\Http\Response
     */
	public function show($id)
	{
		//$projet = Creance::where('token',$token)->first();
          $unite = Unite::find($id);
          $mois = Moi::all();

		return view('/Admin/Unites/show')->with(compact('unite','mois'));
	}

    public function loadData(Request $request){

       /* $full = Excel::load(request()->file('file_to_upload'), function($reader) {
            return Excel::selectSheetsByIndex(1)->load();
        })->get(); */
        Excel::import(new ImportReport(request()->unite_id), request()->file('fichier'));
        return back();
    }

    public function getData(Request $request){
        $mois = '-';
        if($request->moi_id){
            $m = Moi::find($request->moi_id);
            $mois = $m->name;
        }
        $unite = Unite::find($request->unite_id);
        $lines1 = Line::all()->where('unite_id',$request->unite_id)->whereBetween('heure_full',[$request->debut,$request->fin]);
        $lines2 = Line::all()->where('unite_id',$request->unite_id)->whereBetween('heure_chute',[$request->debut,$request->fin]);
        $lines = $lines1->merge($lines2);
        $lignes = $lines->groupBy(function($item){
            return $item->heure_full?date_format($item->heure_full,'d/m/Y'):date_format($item->heure_chute,'d/m/Y');
        });
        //PDF::setOptions(['orientation' => 'landscape']);
        $pdf = PDF::loadView('Admin/Unites/rapport_pdf', compact('lignes','unite','mois'))->setPaper('a4', 'landscape');
        return $pdf->stream("rapport.pdf");
       // return view('Admin/Unites/report')->with(compact('lignes','unite'));
       // dd($lignes);

    }

    public function getCategories(){
        $categories = Category::all();
        return view('Admin/Unites/categories')->with(compact('categories'));
    }


}
