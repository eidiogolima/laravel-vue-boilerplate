<?php

declare(strict_types=1);

use App\Modules\Notifications\Actions\DeleteNotificationAction;
use App\Modules\Notifications\Notifications\SystemAlertNotification;
use App\Modules\Users\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('deletes the notification', function () {
    $user = User::factory()->create();
    $user->notify(new SystemAlertNotification('Alert', 'Message'));

    app(DeleteNotificationAction::class)->handle($user->notifications()->sole());

    expect($user->notifications()->count())->toBe(0);
});
