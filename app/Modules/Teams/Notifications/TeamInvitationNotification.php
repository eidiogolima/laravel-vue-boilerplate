<?php

declare(strict_types=1);

namespace App\Modules\Teams\Notifications;

use App\Modules\Teams\Models\TeamInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TeamInvitationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly TeamInvitation $invitation) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $teamName = $this->invitation->team->name;

        return (new MailMessage)
            ->subject(__('messages.team.invitation_mail.subject', ['team' => $teamName]))
            ->line(__('messages.team.invitation_mail.line', [
                'inviter' => $this->invitation->inviter->name ?? config('app.name'),
                'team' => $teamName,
            ]))
            ->action(__('messages.team.invitation_mail.action'), route('team-invitations.accept', $this->invitation->token))
            ->line(__('messages.team.invitation_mail.outro'));
    }
}
