<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'uuid',
        'user_id',
        'reference',
        'title',
        'category',
        'amount',
        'fee',
        'type',
        'status',
        'recipient_name',
        'recipient_account',
        'recipient_bank',
        'sender_name',
        'narration',
        'channel',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'fee' => 'decimal:2',
            'meta' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFormattedAmountAttribute(): string
    {
        return '₦' . number_format($this->amount, 2);
    }

    public function getFormattedTotalAttribute(): string
    {
        return '₦' . number_format($this->amount + $this->fee, 2);
    }

    public function getIsCreditAttribute(): bool
    {
        return $this->type === 'credit';
    }
}
