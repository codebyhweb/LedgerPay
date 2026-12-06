<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasUuid;

    protected $fillable = [
        'uuid',
        'name',
        'first_name',
        'middle_name',
        'last_name',
        'email',
        'email_verified_at',
        'password',
        'phone',
        'phone_verified_at',
        'date_of_birth',
        'address',
        'city',
        'state',
        'occupation',
        'bvn',
        'nin',
        'kyc_status',
        'kyc_tier',
        'kyc_rejection_reason',
        'two_factor_enabled',
        'two_factor_method',
        'virtual_account_number',
        'partner_bank',
        'wallet_balance',
        'transaction_pin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'transaction_pin',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_enabled' => 'boolean',
            'wallet_balance' => 'decimal:2',
            'kyc_tier' => 'integer',
        ];
    }

    public function getNameAttribute(?string $value): string
    {
        $parts = array_filter([$this->first_name, $this->middle_name, $this->last_name]);
        if (!empty($parts)) {
            return implode(' ', $parts);
        }
        return $value ?? 'LedgerPay User';
    }

    public function getInitialsAttribute(): string
    {
        if ($this->first_name && $this->last_name) {
            return strtoupper(substr($this->first_name, 0, 1) . substr($this->last_name, 0, 1));
        }
        if (!empty($this->name)) {
            $words = explode(' ', trim($this->name));
            $initials = '';
            foreach (array_slice($words, 0, 2) as $w) {
                $initials .= strtoupper(substr($w, 0, 1));
            }
            return $initials ?: 'PT';
        }
        return 'PT';
    }

    public function getFormattedBalanceAttribute(): string
    {
        return '₦' . number_format($this->wallet_balance ?? 0, 2);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class)->latest();
    }

    public function beneficiaries()
    {
        return $this->hasMany(Beneficiary::class)->latest();
    }

    public function bankAccounts()
    {
        return $this->hasMany(BankAccount::class)->latest();
    }

    public function notifications()
    {
        return $this->hasMany(UserNotification::class)->latest();
    }

    public function savedPhones()
    {
        return $this->hasMany(SavedPhone::class)->latest();
    }

    public function savedMeters()
    {
        return $this->hasMany(SavedMeter::class)->latest();
    }

    public function savedDecoders()
    {
        return $this->hasMany(SavedDecoder::class)->latest();
    }

    public function socialBoostOrders()
    {
        return $this->hasMany(SocialBoostOrder::class)->latest();
    }

    public function virtualCards()
    {
        return $this->hasMany(VirtualCard::class)->latest();
    }

    public function virtualCardTransactions()
    {
        return $this->hasMany(VirtualCardTransaction::class)->latest();
    }

    public function virtualNumbers()
    {
        return $this->hasMany(VirtualNumber::class)->latest();
    }

    public function productOrders()
    {
        return $this->hasMany(ProductOrder::class)->latest();
    }
}
