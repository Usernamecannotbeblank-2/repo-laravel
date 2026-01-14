<?php

namespace App\Models;

use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'ime_prezime',
        'broj_telefona',
        'email',
        'name',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
        ];
    }

    public function porudzbinas()
    {
        return $this->hasMany(Porudzbina::class, "kupac_id");
    }
    public function isporuke()
    {
        return $this->hasMany(Porudzbina::class, "vozac_id");
    }
    public function evidencijas()
    {
        return $this->hasMany(Evidencija::class, "radnik_id");
    }
    public function azuriranjes()
    {
        return $this->hasMany(Azuriranje::class, "vlasnik_id");
    }
}
