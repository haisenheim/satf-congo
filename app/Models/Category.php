<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //


    protected $guarded = [];
    protected $appends = ['photo'];

    public function unites()
    {
        return $this->hasMany('App\Models\Unite','category_id');
    }

    public function getPhotoAttribute(){
        $host = request()->getSchemeAndHttpHost();
        $path = $host ."/img/".$this->image;
        return $path;
    }
}
