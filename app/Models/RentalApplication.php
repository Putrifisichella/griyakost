<?php

namespace App\Models;

use App\Models\AccountInvitation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class RentalApplication extends Model
{
    protected $fillable = [
        'full_name',
        'whatsapp_number',
        'property_id',
        'room_type_id',
        'planned_start_date',
        'message',
        'status',
        'reviewed_by',
        'reviewed_at',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'planned_start_date' => 'date',
            'reviewed_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function accountInvitation(): HasOne
    {
        return $this->hasOne(AccountInvitation::class, 'application_id');
    }

    public function tenant(): HasOne
    {
        return $this->hasOne(Tenant::class, 'application_id');
    }
}
