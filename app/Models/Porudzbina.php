<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Porudzbina extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'zaliha_id',
        'kupac_id',
        'vozac_id',
        'status',
        'adresa_isporuke',
        'porucena_kolicina',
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
            'zaliha_id' => 'integer',
            'kupac_id' => 'integer',
            'vozac_id' => 'integer',
            'porucena_kolicina' => 'decimal:2',
        ];
    }

    public function zaliha(): BelongsTo
    {
        return $this->belongsTo(Zaliha::class);
    }

    public function kupac(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kupac_id');
    }

    public function vozac(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vozac_id');
    }
}
