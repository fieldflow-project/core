<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\TransportRequest;

#[Table('cargo_types')]
#[Fillable(['name', 'description', 'is_hazardous', ])]
class CargoType extends Model
{
	use HasFactory;
	
    public function transportRequests(): HasMany
    {
        return $this->hasMany(TransportRequest::class);
    }
}