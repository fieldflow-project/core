<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Counterparty;
use App\Models\Contract;
use App\Models\CargoType;
use App\Models\Location;
use App\Models\User;
use App\Models\Trip;
use App\Models\RequestStatusHistory;
use App\Enums\UserRole;

#[Table('transport_requests')]
#[Fillable([
    'counterparty_id',
    'contract_id',
    'cargo_type_id',
    'from_location_id',
    'to_location_id',
    'cargo_weight_kg',
    'cargo_description',
    'priority',
    'requested_pickup_at',
    'requested_delivery_at',
    'status',
    'created_by',
    'assigned_dispatcher_id',
    'estimated_distance_km',
    'estimated_cost',
    'estimated_fuel_l',
    'notes',
])]
class TransportRequest extends Model
{
	use HasFactory;
	
	protected function casts(): array
	{
		return [
			'requested_pickup_at' => 'datetime',
			'requested_delivery_at' => 'datetime',
			'estimated_distance_km' => 'float',
			'estimated_cost' => 'float',
			'estimated_fuel_l' => 'float',
			'cargo_weight_kg' => 'float',
		];
	}

    public function counterparty(): BelongsTo
    {
        return $this->belongsTo(Counterparty::class);
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function cargoType(): BelongsTo
    {
        return $this->belongsTo(CargoType::class);
    }
	
	public function fromLocation(): BelongsTo
	{
		return $this->belongsTo(Location::class, 'from_location_id');
	}

	public function toLocation(): BelongsTo
	{
		return $this->belongsTo(Location::class, 'to_location_id');
	}

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignedDispatcher(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function requestStatusHistories(): HasMany
    {
        return $this->hasMany(RequestStatusHistory::class);
    }

    public function trip(): HasOne
    {
        return $this->hasOne(Trip::class);
    }
	
	public function scopeVisibleTo($query, User $user)
	{
		if ($user->role === UserRole::MANAGER->value) {
			$query->where('created_by', $user->id);
		}
		if ($user->role === UserRole::DRIVER->value) {
			$query->whereHas('trip', fn ($q) => $q->where('driver_id', $user->driver?->id));
		}
		return $query;
	}
}