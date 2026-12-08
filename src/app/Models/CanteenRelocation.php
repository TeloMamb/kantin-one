<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CanteenRelocation extends Model
{
    use HasUuids;

    protected $fillable = [
        'canteen_id',
        'canteen_code',
        'canteen_name',
        'old_building_id',
        'old_building_name',
        'old_floor_id',
        'old_floor_name',
        'new_building_id',
        'new_building_name',
        'new_floor_id',
        'new_floor_name',
        'relocated_by',
        'relocated_by_name',
    ];

    public function canteen(): BelongsTo
    {
        return $this->belongsTo(Canteen::class)->withTrashed();
    }

    public function oldBuilding(): BelongsTo
    {
        return $this->belongsTo(Building::class, 'old_building_id')->withTrashed();
    }

    public function oldFloor(): BelongsTo
    {
        return $this->belongsTo(Floor::class, 'old_floor_id')->withTrashed();
    }

    public function newBuilding(): BelongsTo
    {
        return $this->belongsTo(Building::class, 'new_building_id')->withTrashed();
    }

    public function newFloor(): BelongsTo
    {
        return $this->belongsTo(Floor::class, 'new_floor_id')->withTrashed();
    }

    public function relocatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'relocated_by');
    }
}
