# Architecture: modular monolith

One deployable Laravel app, organized by feature instead of by technical layer. Every feature lives in `app/Modules/<Module>` under the `App\Modules\<Module>` namespace (covered by the existing `App\` PSR-4 mapping).

## Module layout

```
app/Modules/<Module>/
├── Actions/          single-purpose business logic
├── Concerns/         traits shared by the module's requests
├── Console/Commands/ artisan commands
├── Enums/
├── Http/
│   ├── Controllers/  (Admin/ for admin panel screens)
│   ├── Requests/
│   └── Resources/
├── Listeners/
├── Models/
├── Notifications/
├── Policies/
├── Providers/        <Module>ServiceProvider: policies, listeners, commands
├── Routes/           web.php and/or admin.php
└── Services/         external integrations only
```

Only the folders a module needs exist.

## Modules

| Module         | Responsibility                                                                                                      |
| -------------- | ------------------------------------------------------------------------------------------------------------------- |
| Shared         | Base controller and cross-cutting enums. Depends on no other module.                                                |
| Users          | User model and roles, admin user management, profile and security settings.                                         |
| Auth           | Fortify wiring, Google sign-in, session start.                                                                      |
| Teams          | Teams, members, invitations, current team switching.                                                                |
| Billing        | Plans, subscriptions, Stripe checkout and portal, invoices, failed-payment handling, admin plans and subscriptions. |
| Notifications  | In-app notifications and system alerts.                                                                             |
| EmailTemplates | Email template catalog, preview and test sending.                                                                   |
| ErrorLogs      | Error recording, grouping and the admin error log screens.                                                          |
| Integrations   | Integration status and requirements shown in the admin panel.                                                       |
| Locale         | Supported locales and locale selection.                                                                             |

## Wiring

- `bootstrap/providers.php` registers each module provider.
- `routes/web.php` and `routes/admin.php` require every module's `Routes/web.php` / `Routes/admin.php`. The admin prefix, name and authorization are defined once in `routes/admin.php`.
- Policies, listeners and commands are registered in the module's provider (no auto-discovery outside `app/`).
- Eloquent models point to their factory with `#[UseFactory]`; factories stay in `database/factories`.
- Cross-cutting HTTP middleware stays in `app/Http/Middleware`.

## Rules

- Controllers call Actions; Actions and Models never use the HTTP layer.
- A module may use another module's Actions, Models and Enums, never its Http classes.
- A new feature is a new module, created following the layout above and registered in `bootstrap/providers.php` and the routes files.
- The rules are enforced by `tests/Arch/ModulesTest.php`.
