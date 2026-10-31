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
];
