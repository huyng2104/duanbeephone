<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['order_id', 'method', 'amount', 'status', 'transaction_id'];
    public $timestamps = true;

    public const METHODS = ['cod', 'wallet', 'vnpay', 'momo', 'zalopay', 'bank_transfer', 'credit_card'];
    public const METHOD_LABELS = [
        'cod' => 'COD',
        'wallet' => 'Ví',
        'vnpay' => 'VNPAY',
        'momo' => 'Momo',
        'zalopay' => 'ZaloPay',
        'bank_transfer' => 'Chuyển khoản',
        'credit_card' => 'Thẻ',
    ];
    public const STATUSES = ['pending', 'completed', 'failed'];
    public const STATUS_LABELS = [
        'pending' => 'Chờ xử lý',
        'completed' => 'Thành công',
        'failed' => 'Thất bại',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function getMethodLabelAttribute(): string
    {
        return self::METHOD_LABELS[$this->method] ?? $this->method;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }
}
