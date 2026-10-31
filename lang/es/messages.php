<?php

declare(strict_types=1);

return [
    'error_log' => [
        'resolved' => 'Error marcado como resuelto.',
        'reopened' => 'Error reabierto.',
        'deleted' => 'Registro de error eliminado.',
    ],
    'notifications' => [
        'all_marked_as_read' => 'Todas las notificaciones fueron marcadas como leídas.',
        'deleted' => 'Notificación eliminada.',
        'system_alert_sent' => 'Alerta enviada a :count usuario(s).',
        'samples' => [
            'welcome' => [
                'title' => '¡Bienvenido!',
                'message' => 'Tu cuenta fue creada con éxito. Explora el panel para comenzar.',
            ],
            'maintenance' => [
                'title' => 'Mantenimiento programado',
                'message' => 'El sistema no estará disponible el domingo, de 2:00 a 4:00.',
            ],
        ],
    ],
    'team' => [
        'personal_name' => 'Equipo de :name',
        'created' => 'Equipo creado.',
        'updated' => 'Equipo actualizado.',
        'deleted' => 'Equipo eliminado.',
        'switched' => 'Cambiaste a :team.',
        'left' => 'Saliste del equipo.',
        'member_role_updated' => 'Rol del miembro actualizado.',
        'member_removed' => 'Miembro eliminado del equipo.',
        'invitation_sent' => 'Invitación enviada a :email.',
        'invitation_cancelled' => 'Invitación cancelada.',
        'invitation_accepted' => 'Te uniste a :team.',
        'invitation_mail' => [
            'subject' => 'Te invitaron a unirte a :team',
            'line' => ':inviter te invitó a unirte al equipo :team.',
            'action' => 'Aceptar invitación',
            'outro' => 'Si no esperabas esta invitación, puedes ignorar este correo.',
        ],
    ],
    'email_templates' => [
        'test_sent' => 'Correo de prueba enviado a :email.',
        'team_invitation' => [
            'name' => 'Invitación a un equipo',
            'description' => 'Se envía cuando alguien es invitado a unirse a un equipo.',
        ],
        'verify_email' => [
            'name' => 'Verificación de correo',
            'description' => 'Se envía para confirmar el correo de una cuenta nueva.',
        ],
        'payment_failed' => [
            'name' => 'Pago fallido',
            'description' => 'Se envía al propietario del equipo cuando falla el pago de una suscripción.',
        ],
        'reset_password' => [
            'name' => 'Restablecimiento de contraseña',
            'description' => 'Se envía cuando un usuario solicita restablecer su contraseña.',
        ],
    ],
    'billing' => [
        'plan_changed' => 'Plan cambiado.',
        'subscription_cancelled' => 'Suscripción cancelada. Mantienes el acceso hasta el final del período de facturación.',
        'subscription_resumed' => 'Suscripción reanudada.',
        'payment_failed_mail' => [
            'subject' => 'Falló el pago de :team',
            'line' => 'No pudimos procesar el último pago de la suscripción de :team. Actualiza tu método de pago para mantener tu plan activo.',
            'action' => 'Actualizar método de pago',
            'outro' => 'Si ya lo solucionaste, puedes ignorar este correo.',
        ],
    ],
    'plans' => [
        'created' => 'Plan creado.',
        'updated' => 'Plan actualizado.',
        'deleted' => 'Plan eliminado.',
        'default_changed' => 'Plan predeterminado cambiado.',
    ],
    'subscriptions' => [
        'cancelled' => 'Suscripción cancelada.',
        'resumed' => 'Suscripción reanudada.',
        'plan_changed' => 'Plan de la suscripción cambiado.',
    ],
    'integrations' => [
        'stripe' => [
            'name' => 'Stripe',
            'description' => 'Cobro de suscripciones, checkout y facturas para los equipos.',
            'requirements' => [
                'stripe_key' => 'Clave pública de la API',
                'stripe_secret' => 'Clave secreta de la API',
                'stripe_webhook_secret' => 'Secreto de firma del webhook',
                'stripe_paid_plan' => 'Al menos un plan de pago creado en Stripe',
            ],
            'activation_steps' => [
                'Abre el panel de Stripe y copia las claves de API pública y secreta.',
                'Agrega STRIPE_KEY y STRIPE_SECRET al archivo .env.',
                'Crea un endpoint de webhook que apunte a /stripe/webhook y copia su secreto de firma en STRIPE_WEBHOOK_SECRET.',
                'Crea al menos un plan de pago en Admin > Planes para sincronizarlo con Stripe.',
                'Ejecuta php artisan config:clear para aplicar los cambios.',
            ],
            'deactivation_steps' => [
                'Cancela o migra las suscripciones activas en Admin > Suscripciones.',
                'Elimina STRIPE_KEY, STRIPE_SECRET y STRIPE_WEBHOOK_SECRET del archivo .env.',
                'Desactiva el endpoint de webhook en el panel de Stripe.',
                'Ejecuta php artisan config:clear para aplicar los cambios.',
            ],
        ],
        'google' => [
            'name' => 'Inicio de sesión con Google',
            'description' => 'Permite iniciar sesión y registrarse con la cuenta de Google.',
            'requirements' => [
                'google_client_id' => 'ID de cliente OAuth',
                'google_client_secret' => 'Secreto de cliente OAuth',
            ],
            'activation_steps' => [
                'En la consola de Google Cloud, crea un cliente OAuth de tipo Aplicación web.',
                'Agrega /auth/google/callback de la URL de tu aplicación como URI de redirección autorizada.',
                'Define GOOGLE_CLIENT_ID y GOOGLE_CLIENT_SECRET en el archivo .env.',
                'Ejecuta php artisan config:clear para aplicar los cambios.',
            ],
            'deactivation_steps' => [
                'Elimina GOOGLE_CLIENT_ID y GOOGLE_CLIENT_SECRET del archivo .env.',
                'Ejecuta php artisan config:clear para aplicar los cambios.',
                'Opcionalmente, elimina el cliente OAuth en la consola de Google Cloud.',
                'Quienes solo inician sesión con Google deben restablecer su contraseña para mantener el acceso.',
            ],
        ],
        'mail' => [
            'name' => 'Envío de correos',
            'description' => 'Envía correos de verificación, restablecimiento de contraseña, invitaciones y cobros.',
            'requirements' => [
                'mail_mailer' => 'Proveedor de correo distinto de log o array',
                'mail_sender' => 'Dirección de remitente personalizada',
                'mail_host' => 'Host SMTP que no sea local',
            ],
            'activation_steps' => [
                'Elige un proveedor (SMTP, Resend, Postmark o SES) y obtén sus credenciales.',
                'Define MAIL_MAILER y las credenciales del proveedor, como MAIL_HOST, MAIL_PORT, MAIL_USERNAME y MAIL_PASSWORD, en el archivo .env.',
                'Define MAIL_FROM_ADDRESS con un remitente verificado en tu proveedor.',
                'Ejecuta php artisan config:clear y envía una prueba desde Admin > Plantillas de correo.',
            ],
            'deactivation_steps' => [
                'Define MAIL_MAILER=log en el archivo .env para dejar de enviar correos reales.',
                'Ejecuta php artisan config:clear para aplicar los cambios.',
                'Los correos de verificación, restablecimiento de contraseña e invitación dejarán de llegar.',
            ],
        ],
    ],
];
