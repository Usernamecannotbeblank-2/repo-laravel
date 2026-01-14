<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Parket extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'vrsta_drveta',
        'klasa_parketa',
        'boja',
        'vrsta',
        'cena_po_m2',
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
            'cena_po_m2' => 'decimal:2',
        ];
    }

    public function zalihas(): HasMany
    {
        return $this->hasMany(Zaliha::class);
    }

    public function azuriranjes(): HasMany
    {
        return $this->hasMany(Azuriranje::class);
    }
}
