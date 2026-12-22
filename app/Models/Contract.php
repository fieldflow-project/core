<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Counterparty;
use App\Models\TransportRequest;

#[Table('contracts')]
#[Fillable(['counterparty_id', 'number', 'signed_at', 'valid_until','amount_limit','status', ])]
class Contract extends Model
{
	use HasFactory;
	
	protected $casts = [
		'signed_at' => 'datetime',
		'valid_until' => 'datetime',
	];

    public function counterparty(): BelongsTo
	{
        return $this->belongsTo(Counterparty::class);
    }
	
    public function transportRequests(): HasMany
    {
        return $this->hasMany(TransportRequest::class);
    }
}