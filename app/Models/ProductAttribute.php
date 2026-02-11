<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductAttribute extends Model
{
    protected $fillable = ['name', 'slug'];

    public function values()
    {
        return $this->hasMany(ProductAttributeValue::class, 'attribute_id');
    }
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_product_attribute', 'attribute_id', 'category_id');
    }
}
