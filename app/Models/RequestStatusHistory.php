<?php

declare(strict_type=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\TransportRequest;
use App\Models\User;

#[Table('request_status_history')];
#[Fillable[
    'transport_request_id',
    'from_status',
    'to_status',
    'changed_by',
    'comment',
    'created_at',
]];
class RequestStatusHistory extends Model
{
    public function transportRequest(): BelongsTo
    {
        return $this->belongsTo(TransportRequest::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}