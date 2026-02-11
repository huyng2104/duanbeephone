<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Lang;

class ResetPasswordNotification extends Notification
{
    public function __construct(public string $code, public int $expireMinutes) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(Lang::get('Mã đặt lại mật khẩu'))
            ->line(Lang::get('Bạn vừa yêu cầu đặt lại mật khẩu.'))
            ->line(Lang::get('Mã xác nhận của bạn là:'))
            ->line(Lang::get(':code', ['code' => $this->code]))
            ->line(Lang::get('Mã này sẽ hết hạn sau :count phút.', ['count' => $this->expireMinutes]))
            ->line(Lang::get('Nếu bạn không yêu cầu đặt lại mật khẩu, hãy bỏ qua email này.'));
    }
}
