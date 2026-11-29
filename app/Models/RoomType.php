<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoomType extends Model
{
    protected $fillable = [
        'property_id',
        'name',
        'slug',
        'description',
        'monthly_price',
        'facilities',
        'capacity',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'monthly_price' => 'integer',
            'facilities' => 'array',
            'capacity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function rentalApplications(): HasMany
    {
        return $this->hasMany(RentalApplication::class);
    }

    public function totalActiveRoomsCount(): int
    {
        if ($this->relationLoaded('rooms')) {
            return $this->rooms->where('is_active', true)->count();
        }

        return $this->rooms()->where('is_active', true)->count();
    }

    public function availableRoomsCount(): int
    {
        if ($this->relationLoaded('rooms')) {
            return $this->rooms->filter(fn (Room $room): bool => $room->isAvailable())->count();
        }

        return $this->rooms()->available()->count();
    }
}
