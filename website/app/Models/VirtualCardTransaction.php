<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VirtualCardTransaction extends Model
{
    use HasFactory, HasUuid;

    protected $guarded = ['id'];

    protected $casts = [
        'amount' => 'decimal:2',
        'billing_amount' => 'decimal:2',
    ];

    public function virtualCard()
    {
        return $this->belongsTo(VirtualCard::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
