<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Changement extends Model
{
    
    protected $guarded = ['id'];

    public function velo()
    {
        return $this->belongsTo(Velo::class);
    }
    
    public function technicien()
    {
        return $this->belongsTo(Technicien::class);
    }

    public function ancienne_batterie()
    {
        return $this->belongsTo(Batterie::class, 'id_ancienne_batterie');
    }

    public function nouvelle_batterie()
    {
        return $this->belongsTo(Batterie::class, 'id_nouvelle_batterie');
    }
}
