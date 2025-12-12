<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;

class User extends Authenticatable implements MustVerifyEmail, CanResetPasswordContract
{
    use HasFactory, Notifiable, HasRoles, CanResetPassword;

    protected $guard = 'web';

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'phone_country_code', 
        'address', 'image', 'usertype', 'status', 'last_login_at'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'last_login_at' => 'datetime',
    ];

    // Add these accessors
    public function getProfileImageAttribute()
    {
        if ($this->image) {
            return asset('storage_uploads/buyers/' . $this->image);
        }
        return asset('admincsss/assets/img/default-user.png');
    }

    public function getFormattedPhoneAttribute()
    {
        return $this->phone_country_code . ' ' . $this->phone;
    }

    public function getStatusBadgeAttribute()
    {
        $badgeClass = [
            'active' => 'bg-success',
            'inactive' => 'bg-warning',
            'suspended' => 'bg-danger'
        ][$this->status] ?? 'bg-secondary';
        
        return '<span class="badge ' . $badgeClass . '">' . ucfirst($this->status) . '</span>';
    }

    public function getTypeBadgeAttribute()
    {
        $badgeClass = [
            'user' => 'bg-secondary',
            'seller' => 'bg-warning',
            'premium-user' => 'bg-info'
        ][$this->usertype] ?? 'bg-secondary';
        
        $typeName = ucfirst(str_replace('-', ' ', $this->usertype));
        
        return '<span class="badge ' . $badgeClass . '">' . $typeName . '</span>';
    }

    public function scopeBuyers($query)
    {
        return $query->where('usertype', 'user');
    }

    public function scopeSellers($query)
    {
        return $query->where('usertype', 'seller');
    }

    public function scopePremium($query)
    {
        return $query->where('usertype', 'premium-user');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    public function scopeSuspended($query)
    {
        return $query->where('status', 'suspended');
    }

    // Add relationship for orders (if you have an Order model)
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // Add relationship for reviews (if you have a Review model)
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Add relationship for wishlist (if you have a Wishlist model)
    public function wishlist()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function sendEmailVerificationNotification()
    {
        $this->notify(new \App\Notifications\VerifyEmail);
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new \App\Notifications\ResetPasswordNotification($token));
    }
}