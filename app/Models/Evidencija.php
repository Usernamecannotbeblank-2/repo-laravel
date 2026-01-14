<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evidencija extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'radnik_id',
        'zaliha_id',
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
            'radnik_id' => 'integer',
            'zaliha_id' => 'integer',
            'vreme_azuriranja' => 'datetime',
        ];
    }

    public function radnik(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function zaliha(): BelongsTo
    {
        return $this->belongsTo(Zaliha::class);
    }
}
