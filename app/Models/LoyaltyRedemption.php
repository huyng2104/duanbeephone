<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyRedemption extends Model
{
    protected $fillable = ['user_id', 'type', 'title', 'points', 'promotion_id', 'status', 'note'];

    public const TYPES = ['gift', 'voucher'];
    public const TYPE_LABELS = [
        'gift' => 'Đổi quà',
        'voucher' => 'Đổi mã giảm giá',
    ];

    public const STATUSES = ['pending', 'approved', 'rejected'];
    public const STATUS_LABELS = [
        'pending' => 'Chờ duyệt',
        'approved' => 'Đã duyệt',
        'rejected' => 'Từ chối',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPE_LABELS[$this->type] ?? $this->type;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }
}
