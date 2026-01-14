<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Azuriranje extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'parket_id',
        'vlasnik_id',
        'polje',
        'stara_vrednost',
        'nova_vrednost',
        'vreme_azuriranja',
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
            'parket_id' => 'integer',
            'vlasnik_id' => 'integer',
            'vreme_azuriranja' => 'datetime',
        ];
    }

    public function parket(): BelongsTo
    {
        return $this->belongsTo(Parket::class);
    }

    public function vlasnik(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
