<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ProductMedia;
use App\Models\ProductAttributeValue;
use App\Models\ProductVariant;
use App\Models\Brand;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'is_active',
        'is_new',
        'is_featured',
        'is_bestseller',
        'brand_id',
        'slug',
        'sku',
        'stock',
        'meta',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_new' => 'boolean',
        'is_featured' => 'boolean',
        'is_bestseller' => 'boolean',
        'meta' => 'array',
        'stock' => 'integer',
    ];
    public function media()
    {
        return $this->hasMany(ProductMedia::class)->orderBy('ordering');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_product');
    }


    public function variants()
    {
        return $this->hasMany(ProductVariant::class)->orderBy('id', 'asc');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function attributeValues()
    {
        return $this->belongsToMany(\App\Models\ProductAttributeValue::class, 'product_attribute_value_product', 'product_id', 'value_id');
    }

    public function promotions()
    {
        return $this->belongsToMany(\App\Models\Promotion::class, 'promotion_product');
    }

    public function reviews()
    {
        return $this->hasMany(\App\Models\Review::class);
    }

    public function orderItems()
    {
        return $this->hasMany(\App\Models\OrderItem::class);
    }
}
