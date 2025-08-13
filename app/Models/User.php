<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'is_approved', 'evidence'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function isAdmin()
    {
        return $this->role === 'Admin';
    }

    public function isImam()
    {
        return $this->role === 'Imam';
    }

    public function isUser()
    {
        return $this->role === 'User';
    }
}
