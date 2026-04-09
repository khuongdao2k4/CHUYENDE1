<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Khai báo fillable để tránh Mass Assignment vulnerability
    protected $fillable = [
        'name',
        'price',
        'quantity',
        'category_id',
        'image',
        'description',
    ];

    /**
     * Quan hệ: Product thuộc về 1 Category (belongsTo)
     * Sử dụng: $product->category->name
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
