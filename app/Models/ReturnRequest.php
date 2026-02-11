<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnRequest extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'reason',
        'status',
        'total_refund',
        'admin_note',
    ];

    protected $appends = ['status_label'];

    public const STATUSES = ['requested', 'approved', 'rejected', 'refunded'];
    public const STATUS_LABELS = [
        'requested' => 'Đã gửi yêu cầu',
        'approved' => 'Đã chấp nhận',
        'rejected' => 'Từ chối',
        'refunded' => 'Đã hoàn tiền',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(ReturnItem::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }
}
