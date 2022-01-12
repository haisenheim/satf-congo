<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\ExtendedController;
use App\Models\Category;
use App\Models\Client;
use App\Models\Unite;
use App\User;
use Illuminate\Http\Request;

class ClientController extends ExtendedController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $clients = Client::all();

        return view('/Admin/Clients/index')->with(compact('clients'));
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
        //dd($request->all());
        $ud = [
            'first_name'=>$request->fn,
            'last_name'=>$request->ln,
            'phone'=>$request->user_phone,
            'email'=>$request->user_email,
            'password'=> bcrypt($request->password),
            'role_id'=>2,
        ];
        $data =[
            'name'=>$request->name,
            'phone'=>$request->phone,
            'email'=>$request->email,
            'address'=>$request->address,
        ];
        if(request('photo')){
            $data['image'] = $this->entityImgCreate(request('photo'),'clients',date('HismdYW'));
        }

        $client = Client::create($data);
        $ud['client_id'] = $client->id;
        $ud['token'] = sha1($client->id . date('Yhmids'));
       // dd($ud);
        $user = User::create($ud);
        $request->session()->flash('success','Ok');
        return back();
    }

    public function save(){
        $data = request()->except('photo','_token');
        $id = request()->id;
        $image = request()->image;
        if($image){
            $path = $this->entityImgCreate($image,'clients',time());
            $data['imageUri'] = $path;
        }

        $logo = request()->photo;
        if($logo){
            $path = $this->entityImgCreate($logo,'clients',sha1(time()));
            $data['imageUri'] = $path;
        }
        Client::updateOrCreate(['id'=>$id],$data);
        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Projet  $projet
     * @return \Illuminate\Http\Response
     */
	public function show($id)
	{
        $client = Client::find($id);
        $categories = Category::all();
		return view('/Admin/Clients/show')->with(compact('client','categories'));
	}

    public function addUnite(Request $request){
        $data =[
            'name'=>$request->name,
            'client_id'=>$request->client_id,
            'category_id'=>$request->category_id,
            'immatriculation'=>$request->immatriculation,
            'sensor'=>$request->sensor,
        ];
        if(request('photo')){
            $data['image'] = $this->entityImgCreate(request('photo'),'unites',date('HismdYW'));
        }
        $client = Unite::create($data);
        return back();
    }

}
