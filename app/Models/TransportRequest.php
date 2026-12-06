<?php

declare(strict_type=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Counterparty;
use App\Models\Contract;
use App\Models\CargoType;
use App\Models\Location;
use App\Models\User;
use App\Models\RequestStatusHistory;

#[Table('transport_requests')];
#[Fillable[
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
]];
class TransportRequest extends Model
{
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

    public function FromLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function ToLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function CreatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function AssignedDispatcher(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function RequestStatusHistories(): HasMany
    {
        return $this->belongsTo(RequestStatusHistory::class);
    }
}