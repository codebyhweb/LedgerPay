<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionIssue extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'uuid',
        'ticket_number',
        'full_name',
        'email',
        'phone',
        'transaction_ref',
        'transaction_type',
        'amount',
        'transaction_date',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'transaction_date' => 'datetime',
            'amount' => 'decimal:2',
        ];
    }
}
