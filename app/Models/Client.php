<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    //
    protected $guarded = ['id'];
    protected $appends =['photo'];

   /*  public function articles()
    {
        return $this->hasMany('App\Models\Article');
    } */



    public function unites()
    {
        return $this->hasMany('App\Models\Unite');
    }

    public function getPhotoAttribute(){
        $host = request()->getSchemeAndHttpHost();
        $path = $host ."/img/".$this->image;
        return $this->image?$path:null;
    }

}
