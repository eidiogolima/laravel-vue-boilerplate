<?php

declare(strict_types=1);

return [
    'google' => [
        'login_cancelled' => 'El inicio de sesión con Google fue cancelado.',
        'login_failed' => 'No se pudo iniciar sesión con Google. Inténtalo de nuevo.',
        'email_not_verified' => 'Tu correo de Google no está verificado. Verifícalo en Google e inténtalo de nuevo.',
    ],
    'user' => [
        'cannot_change_own_role' => 'No puedes quitarte tu propio acceso de administrador.',
    ],
    'http' => [
        'page_expired' => 'Tu sesión ha expirado. Inténtalo de nuevo.',
    ],
    'notifications' => [
        'invalid_level' => 'Nivel de alerta no válido. Usa uno de estos: :levels.',
    ],
    'team' => [
        'member_already_exists' => 'Este usuario ya pertenece al equipo.',
        'invitation_expired' => 'Esta invitación ha expirado.',
        'invitation_email_mismatch' => 'Esta invitación fue enviada a otra dirección de correo.',
    ],
    'billing' => [
        'plan_not_available' => 'Este plan no se puede seleccionar ahora.',
        'too_many_members' => 'Este plan permite hasta :limit miembros. Elimina miembros antes de cambiar.',
        'member_limit_reached' => 'Tu plan alcanzó el límite de miembros. Mejora el plan para invitar a más personas.',
    ],
    'plans' => [
        'has_subscribers' => 'Este plan tiene suscriptores. Desactívalo en lugar de eliminarlo.',
    ],
];
