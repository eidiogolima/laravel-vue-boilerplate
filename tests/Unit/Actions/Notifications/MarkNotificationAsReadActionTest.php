<?php

declare(strict_types=1);

use App\Modules\Notifications\Actions\MarkNotificationAsReadAction;
use App\Modules\Notifications\Notifications\SystemAlertNotification;
use App\Modules\Users\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class);

it('marks the notification as read', function () {
    $user = User::factory()->create();
    $user->notify(new SystemAlertNotification('Alert', 'Message'));
    $notification = $user->notifications()->sole();

    app(MarkNotificationAsReadAction::class)->handle($notification);

    expect($notification->fresh()->read_at)->not->toBeNull();
});
