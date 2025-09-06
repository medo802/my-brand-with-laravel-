<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;


class Customer extends Authenticatable
{
    protected $fillable = ['name' , 'email' , 'password' ,  'role' , 'gender' , 'phone' , "num_of_purchases"] ;





     public function cart() {
        return $this->hasMany(Cart::class, 'customer_id');
    }





      /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
    ];





    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

}
