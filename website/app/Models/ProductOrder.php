<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductOrder extends Model
{
    use HasFactory, HasUuid;

    protected $guarded = ['id'];

    protected $casts = [
        'denomination' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'fee' => 'decimal:2',
        'meta_json' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function digitalProduct()
    {
        return $this->belongsTo(DigitalProduct::class);
    }
}
