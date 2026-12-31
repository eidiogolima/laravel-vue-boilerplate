<?php

declare(strict_types=1);

namespace App\Modules\Notifications\Actions;

use App\Modules\Notifications\Notifications\SystemAlertNotification;
use App\Modules\Users\Models\User;
use Illuminate\Database\Eloquent\Collection;

class SendSystemAlertToAllUsersAction
{
    private const int RECIPIENTS_PER_BATCH = 500;

    public function __construct(private readonly SendSystemAlertAction $sendSystemAlert) {}

    public function handle(SystemAlertNotification $alert): int
    {
        $recipientsCount = 0;

        User::query()->chunkById(self::RECIPIENTS_PER_BATCH, function (Collection $users) use ($alert, &$recipientsCount): void {
            $this->sendSystemAlert->handle($users, $alert);
            $recipientsCount += $users->count();
        });

        return $recipientsCount;
    }
}
