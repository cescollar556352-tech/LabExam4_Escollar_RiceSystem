<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['email_verified_at' => 'datetime', 'password' => 'hashed'];

    public function orders() { return $this->hasMany(Order::class, 'created_by'); }
    public function payments() { return $this->hasMany(Payment::class, 'processed_by'); }

    public function isAdmin(): bool { return $this->role === 'admin'; }
}