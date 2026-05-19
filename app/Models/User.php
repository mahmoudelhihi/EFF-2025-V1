<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    // 
    // protected $guarded = [
    //     'id',
    // ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    // type(bdd) => type(app)
    protected function casts(): array
    {
        return [
            // date 2026-02-04
            'email_verified_at' => 'datetime', // datetime 2026-02-4 00:00:00
            'password' => 'hashed', // hash
        ];
    }

    // OneToMany 1 Eleve <=> ... Users
    // public function eleve()
    // {
    //     return $this->belongsTo(Eleve::class);
    // }

    // ManyToMany ... Eleve <=> ... User
    // public function eleves()
    // {
    //     return $this->belongsToMany(Eleve::class);
    // }

    // OneToOne 1 Eleve <=> 1 User
    public function eleve()
    {
        return $this->hasOne(Eleve::class);
    }

}
