<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = ['user_id', 'subject', 'message', 'status', 'priority', 'admin_reply', 'forwarded_to', 'satisfaction_rating'];
    public $timestamps = true;

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
