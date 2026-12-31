<?php

declare(strict_types=1);

namespace App\Modules\EmailTemplates\Http\Controllers\Admin;

use App\Modules\EmailTemplates\Actions\ListEmailTemplatesAction;
use App\Modules\EmailTemplates\Actions\RenderEmailTemplatePreviewAction;
use App\Modules\EmailTemplates\Actions\SendEmailTemplateTestAction;
use App\Modules\EmailTemplates\Enums\EmailPreviewScheme;
use App\Modules\EmailTemplates\Enums\EmailTemplate;
use App\Modules\EmailTemplates\Http\Requests\Admin\EmailTemplates\IndexEmailTemplateRequest;
use App\Modules\EmailTemplates\Http\Requests\Admin\EmailTemplates\PreviewEmailTemplateRequest;
use App\Modules\EmailTemplates\Http\Requests\Admin\EmailTemplates\SendTestEmailTemplateRequest;
use App\Modules\EmailTemplates\Http\Requests\Admin\EmailTemplates\ShowEmailTemplateRequest;
use App\Modules\EmailTemplates\Http\Resources\EmailTemplateResource;
use App\Modules\Shared\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response as HttpResponse;
use Inertia\Inertia;
use Inertia\Response;

class EmailTemplateController extends Controller
{
    public function index(IndexEmailTemplateRequest $request, ListEmailTemplatesAction $listEmailTemplates): Response
    {
        return Inertia::render('admin/email-templates/Index', [
            'templates' => EmailTemplateResource::collection($listEmailTemplates->handle($request->page())),
        ]);
    }

    public function show(ShowEmailTemplateRequest $request, EmailTemplate $template): Response
    {
        return Inertia::render('admin/email-templates/Show', [
            'template' => EmailTemplateResource::make($template)->resolve($request),
            'schemes' => array_column(EmailPreviewScheme::cases(), 'value'),
            'recipient' => $request->user()->email,
        ]);
    }

    public function preview(PreviewEmailTemplateRequest $request, EmailTemplate $template, RenderEmailTemplatePreviewAction $renderPreview): HttpResponse
    {
        return response($renderPreview->handle($template, $request->user(), $request->scheme()))
            ->header('Content-Type', 'text/html; charset=UTF-8')
            ->header('X-Frame-Options', 'SAMEORIGIN')
            ->header('Content-Security-Policy', "default-src 'none'; img-src * data:; style-src 'unsafe-inline'; frame-ancestors 'self'");
    }

    public function sendTest(SendTestEmailTemplateRequest $request, EmailTemplate $template, SendEmailTemplateTestAction $sendTest): RedirectResponse
    {
        $sendTest->handle($template, $request->user());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('messages.email_templates.test_sent', ['email' => $request->user()->email])]);

        return back();
    }
}
