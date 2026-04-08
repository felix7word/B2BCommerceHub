<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'meta_title', 'meta_description', 'meta_keywords', 'sort_order', 'status'
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
