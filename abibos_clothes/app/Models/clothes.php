<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class clothes extends Model
{
    /** @use HasFactory<\Database\Factories\ClothesFactory> */
    use HasFactory;
    protected $fillable = [
      'title',
      'description',
      'price',
  ];
}
