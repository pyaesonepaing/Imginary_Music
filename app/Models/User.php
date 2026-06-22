<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\HasMany;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
    'first_name','last_name','username',
    'profile_image','date_of_birth',
    'email','phone','region','address',
    'password',
];



    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
    'password',
    'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'date_of_birth' => 'date',
            'password' => 'hashed',
        ];
    }

public function vendorProfile()
{
    return $this->hasOne(\App\Models\VendorProfile::class);
}

public function rentals(): HasMany
{
    return $this->hasMany(Rental::class);
}

public function orders(): HasMany
{
    return $this->hasMany(Order::class);
}

public function loyaltyAccount()
{
    return $this->hasOne(LoyaltyAccount::class);
}

public function loyaltyTransactions()
{
    return $this->hasMany(LoyaltyTransaction::class);
}

public function contactMessages(): HasMany
{
    return $this->hasMany(ContactMessage::class);
}

public function reviews(): HasMany
{
    return $this->hasMany(Review::class);
}
public function wishlist()
{
    return $this->belongsToMany(\App\Models\Instrument::class, 'wishlists')
        ->withTimestamps();
}

}
