<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;

class Staff extends Authenticatable
{
    protected $fillable = [


"name" ,
"email" ,
"phone" ,
"password" ,
"birthday",
"gender",
"hireDate",
"salary" ,
"role",
"department",
"employmentType",
"address",
"admin_image",

    ] ;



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
