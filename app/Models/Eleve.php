<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Eleve extends Model
{
    // Eleve::create([...])
    // protected $fillable = [
    //     'nom',
    //     'date_naissance',
    //     'groupe',
    //     'age',
    // ];

    protected $guarded = [
        'id', //auto increment
    ];

    // OneToMany 1 Eleve <=> ... Users
    // public function users()
    // {
    //     return $this->hasMany(User::class);
    // }

    // ManyToMany ... Eleve <=> ... User
    // public function users()
    // {
    //     return $this->belongsToMany(User::class);
    // }

    // OneToOne 1 Eleve <=> 1 User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Ex:
    // OneToMany (Client (hasMany) <=> Commande (belongsTo)) 
    // ManyToMany (Client (belongsToMany) <=> Commande (pivot) <=> Produit (belongsToMany))
    // OneToOne (Eleve (belongsTo) <=> User (hasOne))
    //                  (hasOne)           (belongsTo)

}
