<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletTransaction extends Model
{
    protected $fillable = [
        'wallet_id',
        'type',
        'amount',
        'status',
        'order_id',
        'return_request_id',
        'payment_id',
        'note',
    ];

    public const TYPES = ['deposit', 'withdraw', 'spend', 'refund'];
    public const TYPE_LABELS = [
        'deposit' => 'Nạp tiền',
        'withdraw' => 'Rút tiền',
        'spend' => 'Chi tiêu',
        'refund' => 'Hoàn tiền',
    ];

    public const STATUSES = ['pending', 'completed', 'rejected'];
    public const STATUS_LABELS = [
        'pending' => 'Chờ duyệt',
        'completed' => 'Hoàn thành',
        'rejected' => 'Từ chối',
    ];

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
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
