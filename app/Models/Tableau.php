<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tableau extends Model
{
    //
    protected $guarded = [];
    protected $table = 'tableaux';


    public function lines()
    {
        return $this->hasMany('App\Models\Line');
    }

}
