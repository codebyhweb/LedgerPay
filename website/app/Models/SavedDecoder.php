<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavedDecoder extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'uuid',
        'user_id',
        'provider',
        'smartcard_number',
        'customer_name',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
