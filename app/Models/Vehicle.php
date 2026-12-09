<?php

declare(strict_type=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Trip;

#[Table('vehicles')]
#[Fillable(['place_number', 'type', 'capacity_kg', 'fuel_consumption_per_100km', 'status', 'is_active', ])]
class Vehicle extends Model
{
    public function trips(): HasMany
	{
		return $this->hasMany(Trip::class);
	}
}