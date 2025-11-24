<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shirt extends Model
{
     /** @use HasFactory<\Database\Factories\PostFactory> */
     use HasFactory;

     protected $guarded = ['id'];
}
