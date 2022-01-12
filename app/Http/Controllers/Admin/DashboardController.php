<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Parametre;
use App\Models\Secteur;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

	public function __invoke()
	{
		return view('Admin/dashboard');
	}

    public function wialon(){
        return view('auth.wialon');
    }

    public function saveToken(){
        $p = Parametre::find(1);
        $p->token = request()->token;
        $p->save();
        return response()->json('ok');
    }
}
