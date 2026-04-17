<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'is_admin',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'is_admin' => 'boolean',
    ];

    // Связь с корзиной
    public function cart()
    {
        return $this->hasMany(Cart::class);
    }

    // Связь с заказами
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}