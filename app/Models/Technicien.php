<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Technicien extends Model
{
    protected $guarded = ['id'];

    public function changements()
    {
        return $this->hasMany(Changement::class);
    }
}
