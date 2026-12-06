<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavedPhone extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'uuid',
        'user_id',
        'name',
        'phone_number',
        'network',
    ];

    public function getPhoneAttribute(): ?string
    {
        return $this->phone_number;
    }

    public function getLabelAttribute(): ?string
    {
        return $this->name;
    }

    public function setPhoneAttribute($value): void
    {
        $this->attributes['phone_number'] = $value;
    }

    public function setLabelAttribute($value): void
    {
        $this->attributes['name'] = $value;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
