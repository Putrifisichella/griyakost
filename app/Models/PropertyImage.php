<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyImage extends Model
{
    /**
     * Kolom yang boleh diisi melalui mass assignment.
     */
    protected $fillable = [
        'property_id',
        'image_path',
        'caption',
        'sort_order',
        'is_primary',
    ];

    /**
     * Konversi tipe data atribut.
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_primary' => 'boolean',
        ];
    }

    /**
     * Relasi: foto dimiliki oleh satu properti.
     */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
