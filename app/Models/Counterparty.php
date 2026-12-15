<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Contract;
use App\Models\TransportRequest;

#[Table('counterparties')]
#[Fillable(['name', 'inn', 'contract_person', 'phone', 'email', 'address', 'is_active', ])]
class Counterparty extends Model
{
	use HasFactory;
	
    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    public function transportRequests(): HasMany
    {
        return $this->hasMany(TransportRequest::class);
    }
}