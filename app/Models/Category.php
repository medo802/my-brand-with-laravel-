<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ["category_name" , "short_descripton" , "category_image"] ; 
}
