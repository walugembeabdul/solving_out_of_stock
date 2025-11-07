<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Str;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory,HasApiTokens, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $guarded=[];
    const IS_PHARMACIST='pharmacist';
    const IS_ADMIN='admin';
    const IS_CUSTOMER='customer';
    const IS_DELIVERY='delivery';
    const IS_INVETORY='inventory';
    const IS_CASHIER='cashier';
const EMAIL_VERIFIED=1;
const EMAIL_NOT_VERIFIED=0;
    public static function getCode(){
        $code=Str::random(4) . 'banzoic';
        return $code;
    }
    public function pharmacies(){
        return $this->hasMany(Pharmacy::class);
    }



    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
