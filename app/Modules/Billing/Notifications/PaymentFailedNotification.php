<?php

declare(strict_types=1);

namespace App\Modules\Billing\Notifications;

use App\Modules\Teams\Models\Team;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentFailedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Team $team) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('messages.billing.payment_failed_mail.subject', ['team' => $this->team->name]))
            ->line(__('messages.billing.payment_failed_mail.line', ['team' => $this->team->name]))
            ->action(__('messages.billing.payment_failed_mail.action'), route('teams.billing.show', $this->team))
            ->line(__('messages.billing.payment_failed_mail.outro'));
    }
}
