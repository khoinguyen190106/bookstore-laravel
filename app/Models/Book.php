<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books';

    protected $fillable = [
    'category_id',
    'author_id',
    'publisher_id',
    'series_id',
    'title',
    'slug',
    'price',
    'sale_price',
    'quantity',
    'description',
    'cover_image',
    'target_audience',
    'size',
    'pages',
    'format',
];


    // Quan hệ danh mục
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Quan hệ tác giả
    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    // Quan hệ nhà xuất bản
    public function publisher()
    {
        return $this->belongsTo(Publisher::class);
    }

    
    // Quan hệ với OrderItem
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
