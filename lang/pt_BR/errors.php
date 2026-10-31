<?php

declare(strict_types=1);

return [
    'google' => [
        'login_cancelled' => 'O login com o Google foi cancelado.',
        'login_failed' => 'Não foi possível entrar com o Google. Tente novamente.',
        'email_not_verified' => 'Seu e-mail do Google não está verificado. Verifique-o no Google e tente novamente.',
    ],
    'user' => [
        'cannot_change_own_role' => 'Você não pode remover o seu próprio acesso de administrador.',
    ],
    'http' => [
        'page_expired' => 'Sua sessão expirou. Tente novamente.',
    ],
    'notifications' => [
        'invalid_level' => 'Nível de alerta inválido. Use um destes: :levels.',
    ],
    'team' => [
        'member_already_exists' => 'Este usuário já faz parte do time.',
        'invitation_expired' => 'Este convite expirou.',
        'invitation_email_mismatch' => 'Este convite foi enviado para outro endereço de e-mail.',
    ],
    'billing' => [
        'plan_not_available' => 'Este plano não pode ser selecionado agora.',
        'too_many_members' => 'Este plano permite até :limit membros. Remova membros antes de trocar.',
        'member_limit_reached' => 'Seu plano atingiu o limite de membros. Faça upgrade para convidar mais pessoas.',
    ],
    'plans' => [
        'has_subscribers' => 'Este plano tem assinantes. Desative-o em vez de excluí-lo.',
    ],
];
