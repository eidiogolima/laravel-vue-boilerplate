<?php

declare(strict_types=1);

namespace App\Actions\EmailTemplates;

use App\Enums\EmailTemplate;
use App\Enums\TeamRole;
use App\Models\Team;
use App\Models\TeamInvitation;
use App\Models\User;
use App\Notifications\PaymentFailedNotification;
use App\Notifications\TeamInvitationNotification;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Str;

class BuildEmailTemplateMessageAction
{
    public function handle(EmailTemplate $template, User $recipient): MailMessage
    {
        return match ($template) {
            EmailTemplate::TeamInvitation => (new TeamInvitationNotification($this->sampleInvitation($recipient)))->toMail($recipient),
            EmailTemplate::VerifyEmail => (new VerifyEmail)->toMail($recipient),
            EmailTemplate::ResetPassword => (new ResetPassword(Str::random(64)))->toMail($recipient),
            EmailTemplate::PaymentFailed => (new PaymentFailedNotification($this->sampleTeam()))->toMail($recipient),
        };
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
