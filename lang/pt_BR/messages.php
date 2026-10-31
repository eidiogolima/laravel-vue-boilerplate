<?php

declare(strict_types=1);

return [
    'error_log' => [
        'resolved' => 'Erro marcado como resolvido.',
        'reopened' => 'Erro reaberto.',
        'deleted' => 'Registro de erro excluído.',
    ],
    'notifications' => [
        'all_marked_as_read' => 'Todas as notificações foram marcadas como lidas.',
        'deleted' => 'Notificação excluída.',
        'system_alert_sent' => 'Alerta enviado para :count usuário(s).',
        'samples' => [
            'welcome' => [
                'title' => 'Bem-vindo!',
                'message' => 'Sua conta foi criada com sucesso. Explore o painel para começar.',
            ],
            'maintenance' => [
                'title' => 'Manutenção programada',
                'message' => 'O sistema ficará indisponível no domingo, das 02h às 04h.',
            ],
        ],
    ],
    'team' => [
        'personal_name' => 'Time de :name',
        'created' => 'Time criado.',
        'updated' => 'Time atualizado.',
        'deleted' => 'Time excluído.',
        'switched' => 'Você mudou para :team.',
        'left' => 'Você saiu do time.',
        'member_role_updated' => 'Papel do membro atualizado.',
        'member_removed' => 'Membro removido do time.',
        'invitation_sent' => 'Convite enviado para :email.',
        'invitation_cancelled' => 'Convite cancelado.',
        'invitation_accepted' => 'Você entrou em :team.',
        'invitation_mail' => [
            'subject' => 'Você foi convidado para entrar em :team',
            'line' => ':inviter convidou você para o time :team.',
            'action' => 'Aceitar convite',
            'outro' => 'Se você não esperava este convite, ignore este e-mail.',
        ],
    ],
    'email_templates' => [
        'test_sent' => 'E-mail de teste enviado para :email.',
        'team_invitation' => [
            'name' => 'Convite para um time',
            'description' => 'Enviado quando alguém é convidado para entrar em um time.',
        ],
        'verify_email' => [
            'name' => 'Verificação de e-mail',
            'description' => 'Enviado para confirmar o e-mail de uma conta nova.',
        ],
        'payment_failed' => [
            'name' => 'Falha no pagamento',
            'description' => 'Enviado ao proprietário do time quando o pagamento de uma assinatura falha.',
        ],
        'reset_password' => [
            'name' => 'Redefinição de senha',
            'description' => 'Enviado quando um usuário solicita redefinir a senha.',
        ],
    ],
    'billing' => [
        'plan_changed' => 'Plano alterado.',
        'subscription_cancelled' => 'Assinatura cancelada. Você mantém o acesso até o fim do período de cobrança.',
        'subscription_resumed' => 'Assinatura retomada.',
        'payment_failed_mail' => [
            'subject' => 'Falha no pagamento de :team',
            'line' => 'Não conseguimos processar o último pagamento da assinatura de :team. Atualize a forma de pagamento para manter seu plano ativo.',
            'action' => 'Atualizar forma de pagamento',
            'outro' => 'Se você já resolveu isso, ignore este e-mail.',
        ],
    ],
    'plans' => [
        'created' => 'Plano criado.',
        'updated' => 'Plano atualizado.',
        'deleted' => 'Plano excluído.',
        'default_changed' => 'Plano padrão alterado.',
    ],
    'subscriptions' => [
        'cancelled' => 'Assinatura cancelada.',
        'resumed' => 'Assinatura retomada.',
        'plan_changed' => 'Plano da assinatura alterado.',
    ],
];
