<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    /**
     * Quan hệ: 1 Category có nhiều Product (hasMany)
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
