<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavedMeter extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'uuid',
        'user_id',
        'disco_name',
        'meter_number',
        'meter_type',
        'customer_name',
        'address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
