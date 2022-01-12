<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Line extends Model
{
    //
    protected $guarded = [];
    protected $table = 'tlines';
    protected $dates = ['heure_full','heure_chute'];
    
    public function unite()
    {
        return $this->belongsTo('App\Models\Unite');
    }

    public function tableau()
    {
        return $this->belongsTo('App\Models\Table');
    }

    public function getPhotoAttribute(){
        $host = request()->getSchemeAndHttpHost();
            $path = $host."/img/".$this->image;
        return $path;
    }

}
