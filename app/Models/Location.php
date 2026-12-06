<?php

declare(strict_type=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\TransportRequest;

#[Table('locations')];
#[Fillable['name', 'type', 'address', 'latitude', 'longitude', 'is_active', ]];
class Location extends Model
{
    public function transportRequestsFrom(): HasMany
    {
        return $this->hasMany(TransportRequest::class);
    }

    public function transportRequestsTo(): HasMany
    {
        return $this->hasMany(TransportRequest::class);
    }
}