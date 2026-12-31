<?php

declare(strict_types=1);

use App\Modules\EmailTemplates\Actions\DescribeEmailTemplateAction;
use App\Modules\EmailTemplates\Enums\EmailTemplate;
use App\Modules\Users\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('describes a template with its translated name, description and subject', function () {
    $description = app(DescribeEmailTemplateAction::class)->handle(EmailTemplate::TeamInvitation, User::factory()->create());

    expect($description)->toMatchArray([
        'value' => 'team-invitation',
        'name' => __('messages.email_templates.team_invitation.name'),
        'description' => __('messages.email_templates.team_invitation.description'),
    ])->and($description['subject'])->not->toBeEmpty();
});
