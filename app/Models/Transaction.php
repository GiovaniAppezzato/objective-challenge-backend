<?php

namespace App\Models;

use App\Enums\PaymentMethodEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'account_id',
        'payment_method',
        'amount',
        'fee',
    ];

    protected $casts = [
        'amount' => 'integer',
        'fee' => 'integer',
        'payment_method' => PaymentMethodEnum::class,
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }
}
