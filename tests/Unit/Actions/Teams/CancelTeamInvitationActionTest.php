<?php

declare(strict_types=1);

use App\Modules\Teams\Actions\CancelTeamInvitationAction;
use App\Modules\Teams\Models\TeamInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('deletes the invitation', function () {
    $invitation = TeamInvitation::factory()->create();

    app(CancelTeamInvitationAction::class)->handle($invitation);

    expect($invitation->fresh())->toBeNull();
});
