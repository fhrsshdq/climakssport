<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable
{
    use HasFactory, Notifiable;
    
    protected $fillable = ['name', 'email', 'phone', 'password', 'address', 'membership_tier'];
    protected $hidden = ['password', 'remember_token'];

    public function isVip(): bool
    {
        return strtolower((string) ($this->membership_tier ?? 'regular')) === 'vip';
    }
}