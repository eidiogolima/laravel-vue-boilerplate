<?php

declare(strict_types=1);

namespace App\Actions\EmailTemplates;

use App\Enums\EmailTemplate;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Illuminate\Support\Collection;

class ListEmailTemplatesAction
{
    /**
     * @return LengthAwarePaginator<int, EmailTemplate>
     */
    public function handle(int $page = 1, int $perPage = 15): LengthAwarePaginator
    {
        /** @var Collection<int, EmailTemplate> $templates */
        $templates = collect(EmailTemplate::cases());

        return new Paginator(
            $templates->forPage($page, $perPage)->values(),
            $templates->count(),
            $perPage,
            $page,
            ['path' => Paginator::resolveCurrentPath()],
        );
    }
}
