<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;

class Admin extends Authenticatable implements MustVerifyEmail, CanResetPasswordContract
{
    use HasFactory, Notifiable, HasRoles, CanResetPassword;

    protected $guard = 'admin';

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'phone_country_code', 'address', 'image'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Add this accessor for image URL
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage_uploads/admins/' . $this->image);
        }
        return asset('admincsss/assets/img/default-user.png');
    }

    // Check if image exists in storage
    public function getImageExistsAttribute()
    {
        if ($this->image) {
            return \Illuminate\Support\Facades\Storage::disk('storage_uploads')->exists('admins/' . $this->image);
        }
        return false;
    }

    public function sendEmailVerificationNotification()
    {
        $this->notify(new \App\Notifications\AdminVerifyEmail);
    }

    public function getEmailForVerification()
    {
        return $this->email;
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new \App\Notifications\AdminResetPasswordNotification($token));
    }
}