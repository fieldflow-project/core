<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Contract;
use App\Models\User;

#[Table('drivers')]
#[Fillable(['user_id', 'full_name', 'phone', 'license_number', 'license_category', 'status', ])]
class Driver extends Model
{
	use HasFactory;
	
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}