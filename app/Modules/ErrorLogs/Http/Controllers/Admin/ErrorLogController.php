<?php

declare(strict_types=1);

namespace App\Modules\ErrorLogs\Http\Controllers\Admin;

use App\Modules\ErrorLogs\Actions\DeleteErrorLogAction;
use App\Modules\ErrorLogs\Actions\ListErrorLogOccurrencesAction;
use App\Modules\ErrorLogs\Actions\ListErrorLogsAction;
use App\Modules\ErrorLogs\Actions\SummarizeErrorLogOccurrencesAction;
use App\Modules\ErrorLogs\Actions\SummarizeErrorLogsAction;
use App\Modules\ErrorLogs\Actions\UpdateErrorLogResolutionAction;
use App\Modules\ErrorLogs\Http\Requests\Admin\ErrorLogs\DestroyErrorLogRequest;
use App\Modules\ErrorLogs\Http\Requests\Admin\ErrorLogs\IndexErrorLogRequest;
use App\Modules\ErrorLogs\Http\Requests\Admin\ErrorLogs\ShowErrorLogRequest;
use App\Modules\ErrorLogs\Http\Requests\Admin\ErrorLogs\TriggerTestErrorRequest;
use App\Modules\ErrorLogs\Http\Requests\Admin\ErrorLogs\UpdateErrorLogResolutionRequest;
use App\Modules\ErrorLogs\Http\Resources\ErrorLogDetailResource;
use App\Modules\ErrorLogs\Http\Resources\ErrorLogResource;
use App\Modules\ErrorLogs\Models\ErrorLog;
use App\Modules\Shared\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

class ErrorLogController extends Controller
{
    public function index(
        IndexErrorLogRequest $request,
        ListErrorLogsAction $listErrorLogs,
        SummarizeErrorLogsAction $summarizeErrorLogs,
    ): Response {
        return Inertia::render('admin/error-logs/Index', [
            'errorLogs' => ErrorLogResource::collection($listErrorLogs->handle(
                $request->search(),
                $request->resolution(),
                $request->statusCodeRange(),
                $request->sortOrder(),
            )),
            'summary' => $summarizeErrorLogs->handle(),
            'filters' => [
                'search' => $request->search() ?? '',
                'resolution' => $request->resolution()->value,
                'status' => $request->statusCodeRange()->value ?? '',
                'sort' => $request->sortOrder()->value,
            ],
        ]);
    }

    public function show(
        ShowErrorLogRequest $request,
        ErrorLog $errorLog,
        ListErrorLogOccurrencesAction $listOccurrences,
        SummarizeErrorLogOccurrencesAction $summarizeOccurrences,
    ): Response {
        $errorLog->load('user:id,name,email,avatar');

        return Inertia::render('admin/error-logs/Show', [
            'errorLog' => ErrorLogDetailResource::make($errorLog)->resolve($request),
            'occurrences' => ErrorLogResource::collection($listOccurrences->handle($errorLog)),
            'occurrenceSummary' => $summarizeOccurrences->handle($errorLog),
        ]);
    }

    public function updateResolution(
        UpdateErrorLogResolutionRequest $request,
        ErrorLog $errorLog,
        UpdateErrorLogResolutionAction $updateResolution,
    ): RedirectResponse {
        $updateResolution->handle($errorLog, $request->isResolved());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => $request->isResolved() ? __('messages.error_log.resolved') : __('messages.error_log.reopened'),
        ]);

        return back();
    }

    public function destroy(
        DestroyErrorLogRequest $request,
        ErrorLog $errorLog,
        DeleteErrorLogAction $deleteErrorLog,
    ): RedirectResponse {
        $deleteErrorLog->handle($errorLog);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.error_log.deleted')]);

        return to_route('admin.error-logs.index');
    }

    public function triggerTestError(TriggerTestErrorRequest $request): never
    {
        throw new RuntimeException('Intentional test error triggered from the admin panel.');
    }
}
