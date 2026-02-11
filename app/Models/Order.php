<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'status',
        'total_price',
        'subtotal',
        'shipping_fee',
        'discount_amount',
        'coupon_code',
        'payment_method',
        'payment_status',
        'shipping_name',
        'shipping_phone',
        'shipping_address_line',
        'shipping_ward',
        'shipping_district',
        'shipping_province',
        'notes',
        'cancel_reason',
        'return_status',
        'return_note',
    ];
    public $timestamps = true;

    public const STATUSES = ['pending', 'packing', 'shipping', 'delivered', 'received', 'cancelled'];
    public const RETURN_STATUSES = ['none', 'requested', 'approved', 'rejected', 'refunded'];
    public const STATUS_FLOW = ['pending', 'packing', 'shipping', 'delivered', 'received'];
    public const STATUS_LABELS = [
        'pending' => 'Chờ xử lý',
        'packing' => 'Đang đóng hàng',
        'shipping' => 'Đang giao',
        'delivered' => 'Giao thành công',
        'received' => 'Đã nhận được hàng',
        'cancelled' => 'Đã hủy',
    ];
    public const RETURN_STATUS_LABELS = [
        'none' => 'Không có',
        'requested' => 'Yêu cầu đổi/trả',
        'approved' => 'Đã chấp nhận',
        'rejected' => 'Từ chối',
        'refunded' => 'Đã hoàn tiền',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function returnRequests()
    {
        return $this->hasMany(ReturnRequest::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public static function getStatusBadgeClass(string $status): string
    {
        switch ($status) {
            case 'pending':
                return 'bg-warning text-dark';
            case 'packing':
                return 'bg-info text-dark';
            case 'shipping':
                return 'bg-primary';
            case 'delivered':
                return 'bg-success';
            case 'received':
                return 'bg-success';
            case 'cancelled':
                return 'bg-danger';
            default:
                return 'bg-secondary';
        }
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return self::getStatusBadgeClass($this->status);
    }

    public function getReturnStatusLabelAttribute(): string
    {
        return self::RETURN_STATUS_LABELS[$this->return_status] ?? ($this->return_status ?? '');
    }

    public function canTransitionTo(string $nextStatus): bool
    {
        if ($this->status === 'cancelled') {
            return false;
        }

        if ($nextStatus === 'cancelled') {
            return true;
        }

        if ($nextStatus === $this->status) {
            return true;
        }

        $currentIndex = array_search($this->status, self::STATUS_FLOW, true);
        $nextIndex = array_search($nextStatus, self::STATUS_FLOW, true);

        if ($currentIndex === false || $nextIndex === false) {
            return false;
        }

        return $nextIndex === $currentIndex + 1;
    }
}
