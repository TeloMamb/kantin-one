<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'building_id',
    'floor_id',
    'code',
    'name',
    'description',
    'is_active',
])]
class Canteen extends Model
{
    use HasUuids, SoftDeletes;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class)->withTrashed();
    }

    public function floor(): BelongsTo
    {
        return $this->belongsTo(Floor::class)->withTrashed();
    }

    public function relocations(): HasMany
    {
        return $this->hasMany(CanteenRelocation::class)
            ->latest();
    }
}
