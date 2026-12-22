<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\TransportRequest;
use App\Models\Vehicle;
use App\Models\Driver;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Table('trips')]
#[Fillable([
    'transport_request_id',
    'vehicle_id',
    'driver_id',
    'status',
    'started_at',
    'completed_at',
    'actual_distance_km',
    'actual_fuel_l',
    'notes',
])]
class Trip extends Model
{
	use HasFactory;

	protected function casts(): array
	{
		return [
			'started_at' => 'datetime',
			'completed_at' => 'datetime',
			'actual_distance_km' => 'float',
			'actual_fuel_l' => 'float',
		];
	}

    public function transportRequest(): BelongsTo
    {
        return $this->belongsTo(TransportRequest::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }
}