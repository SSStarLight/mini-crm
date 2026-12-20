<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'username',
        'email',
        'password_hash',
        'role',
        'phone',
        'account_status',
        'last_login',
        'profile_photo',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'last_login' => 'datetime',
            'account_status' => 'boolean',
            'password_hash' => 'hashed',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class, 'assigned_sales_id', 'id');
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class, 'assigned_sales_id', 'id');
    }

    public function followups(): HasMany
    {
        return $this->hasMany(FollowUp::class, 'created_by', 'id');
    }
}
