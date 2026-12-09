<?php

declare(strict_type=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\TransportRequest;

#[Table('cargo_types')]
#[Fillable(['name', 'description', 'is_hazardous', ])]
class CargoType extends Model
{
    public function transportRequests(): HasMany
    {
        return $this->hasMany(TransportRequest::class);
    }
}