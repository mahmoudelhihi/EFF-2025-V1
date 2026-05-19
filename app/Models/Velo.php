<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Velo extends Model
{

    // !create()
    protected $guarded = ['id'];

    // create()
    // protected $fillable = [
    //     ...
    // ];

    public function batteries()
    {
        return $this->hasMany(Batterie::class);
    }

    public function changements()
    {
        return $this->hasMany(Changement::class);
    }
}
