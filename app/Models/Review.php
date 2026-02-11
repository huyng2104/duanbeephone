<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['product_id', 'user_id', 'rating', 'comment', 'status', 'admin_reply', 'reviewed_at'];
    public $timestamps = true;

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public const STATUSES = ['pending', 'approved', 'hidden'];
    public const STATUS_LABELS = [
        'pending' => 'Chờ duyệt',
        'approved' => 'Hiển thị',
        'hidden' => 'Ẩn',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function images()
    {
        return $this->hasMany(ReviewImage::class);
    }
}
