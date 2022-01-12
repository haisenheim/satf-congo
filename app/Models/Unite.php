<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unite extends Model
{
    //
    protected $guarded = [];
    public function client()
    {
        return $this->belongsTo('App\Models\Client');
    }

    public function category()
    {
        return $this->belongsTo('App\Models\Category');
    }
    
    public function lignes()
    {
        return $this->hasMany('App\Models\ligne');
    }

    public function getPhotoAttribute(){
        $host = request()->getSchemeAndHttpHost();
            $path = $host."/img/".$this->image;
        return $path;
    }

}
