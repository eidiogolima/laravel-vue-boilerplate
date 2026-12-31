<?php

declare(strict_types=1);

namespace App\Modules\EmailTemplates\Actions;

use App\Modules\Billing\Notifications\PaymentFailedNotification;
use App\Modules\EmailTemplates\Enums\EmailTemplate;
use App\Modules\Teams\Enums\TeamRole;
use App\Modules\Teams\Models\Team;
use App\Modules\Teams\Models\TeamInvitation;
use App\Modules\Teams\Notifications\TeamInvitationNotification;
use App\Modules\Users\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Str;
use UnexpectedValueException;

class BuildEmailTemplateMessageAction
{
    public function handle(EmailTemplate $template, User $recipient): MailMessage
    {
        $message = match ($template) {
            EmailTemplate::TeamInvitation => (new TeamInvitationNotification($this->sampleInvitation($recipient)))->toMail($recipient),
            EmailTemplate::VerifyEmail => (new VerifyEmail)->toMail($recipient),
            EmailTemplate::ResetPassword => (new ResetPassword(Str::random(64)))->toMail($recipient),
            EmailTemplate::PaymentFailed => (new PaymentFailedNotification($this->sampleTeam()))->toMail($recipient),
        };

        return $message instanceof MailMessage
            ? $message
            : throw new UnexpectedValueException('The email template must build a MailMessage.');
    }

    private function sampleTeam(): Team
    {
        return (new Team(['name' => config('app.name')]))->forceFill(['id' => 1]);
    }

    private function sampleInvitation(User $recipient): TeamInvitation
    {
        $invitation = new TeamInvitation([
            'email' => $recipient->email,
            'role' => TeamRole::Member,
            'token' => Str::random(64),
        ]);

        return $invitation
            ->setRelation('team', $this->sampleTeam())
            ->setRelation('inviter', $recipient);
    }
}
