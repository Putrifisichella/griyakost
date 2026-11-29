<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    /**
     * Kolom yang boleh diisi melalui mass assignment.
     */
    protected $fillable = [
        'name',
        'slug',
        'address',
        'description',
        'is_active',
    ];

    /**
     * Konversi tipe data atribut.
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relasi: satu properti memiliki banyak foto.
     */
    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class);
    }

    /**
     * Relasi: satu properti memiliki banyak tipe kamar.
     */
    public function roomTypes(): HasMany
    {
        return $this->hasMany(RoomType::class);
    }

    /**
     * Relasi: satu properti memiliki banyak pengajuan sewa.
     */
    public function rentalApplications(): HasMany
    {
        return $this->hasMany(RentalApplication::class);
    }

    public function primaryImage(): ?PropertyImage
    {
        return $this->images->sortByDesc('is_primary')->sortBy('sort_order')->first();
    }

    public function startingMonthlyPrice(): ?int
    {
        $activeTypes = $this->roomTypes->where('is_active', true);

        if ($activeTypes->isEmpty()) {
            return null;
        }

        return (int) $activeTypes->min('monthly_price');
    }

    public function availableRoomsCount(): int
    {
        return (int) $this->roomTypes
            ->where('is_active', true)
            ->sum(fn (RoomType $roomType): int => $roomType->availableRoomsCount());
    }

    public function totalActiveRoomsCount(): int
    {
        return (int) $this->roomTypes
            ->where('is_active', true)
            ->sum(fn (RoomType $roomType): int => $roomType->totalActiveRoomsCount());
    }
}
