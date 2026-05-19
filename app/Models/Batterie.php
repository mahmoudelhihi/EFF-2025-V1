<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Batterie extends Model
{
    
    protected $guarded = ['id'];

    public function velo()
    {
        return $this->belongsTo(Velo::class);
    }

    public function changements()
    {
        return $this->hasMany(Changement::class);
    }

}
