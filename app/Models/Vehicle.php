<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Trip;

#[Table('vehicles')]
#[Fillable(['plate_number', 'type', 'capacity_kg', 'fuel_consumption_per_100km', 'status', 'is_active', ])]
class Vehicle extends Model
{
	use HasFactory;
	
    public function trips(): HasMany
	{
		return $this->hasMany(Trip::class);
	}
}