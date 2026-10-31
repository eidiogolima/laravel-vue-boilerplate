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
    'integrations' => [
        'stripe' => [
            'name' => 'Stripe',
            'description' => 'Cobrança de assinaturas, checkout e faturas para os times.',
            'requirements' => [
                'stripe_key' => 'Chave pública da API',
                'stripe_secret' => 'Chave secreta da API',
                'stripe_webhook_secret' => 'Segredo de assinatura do webhook',
                'stripe_paid_plan' => 'Pelo menos um plano pago criado no Stripe',
            ],
            'activation_steps' => [
                'Abra o painel do Stripe e copie as chaves de API pública e secreta.',
                'Adicione STRIPE_KEY e STRIPE_SECRET ao arquivo .env.',
                'Crie um endpoint de webhook apontando para /stripe/webhook e copie o segredo de assinatura para STRIPE_WEBHOOK_SECRET.',
                'Crie pelo menos um plano pago em Admin > Planos para sincronizá-lo com o Stripe.',
                'Execute php artisan config:clear para aplicar as mudanças.',
            ],
            'deactivation_steps' => [
                'Cancele ou migre as assinaturas ativas em Admin > Assinaturas.',
                'Remova STRIPE_KEY, STRIPE_SECRET e STRIPE_WEBHOOK_SECRET do arquivo .env.',
                'Desative o endpoint de webhook no painel do Stripe.',
                'Execute php artisan config:clear para aplicar as mudanças.',
            ],
        ],
        'google' => [
            'name' => 'Login com Google',
            'description' => 'Permite entrar e se cadastrar com a conta do Google.',
            'requirements' => [
                'google_client_id' => 'ID do cliente OAuth',
                'google_client_secret' => 'Segredo do cliente OAuth',
            ],
            'activation_steps' => [
                'No console do Google Cloud, crie um cliente OAuth do tipo Aplicativo da Web.',
                'Adicione /auth/google/callback da URL da sua aplicação como URI de redirecionamento autorizado.',
                'Defina GOOGLE_CLIENT_ID e GOOGLE_CLIENT_SECRET no arquivo .env.',
                'Execute php artisan config:clear para aplicar as mudanças.',
            ],
            'deactivation_steps' => [
                'Remova GOOGLE_CLIENT_ID e GOOGLE_CLIENT_SECRET do arquivo .env.',
                'Execute php artisan config:clear para aplicar as mudanças.',
                'Opcionalmente, exclua o cliente OAuth no console do Google Cloud.',
                'Quem entra apenas com o Google precisa redefinir a senha para manter o acesso.',
            ],
        ],
        'mail' => [
            'name' => 'Envio de e-mails',
            'description' => 'Envia e-mails de verificação, redefinição de senha, convites e cobrança.',
            'requirements' => [
                'mail_mailer' => 'Provedor de e-mail diferente de log ou array',
                'mail_sender' => 'Endereço de remetente personalizado',
                'mail_host' => 'Host SMTP que não seja local',
            ],
            'activation_steps' => [
                'Escolha um provedor (SMTP, Resend, Postmark ou SES) e obtenha as credenciais.',
                'Defina MAIL_MAILER e as credenciais do provedor, como MAIL_HOST, MAIL_PORT, MAIL_USERNAME e MAIL_PASSWORD, no arquivo .env.',
                'Defina MAIL_FROM_ADDRESS com um remetente verificado no seu provedor.',
                'Execute php artisan config:clear e envie um teste em Admin > Templates de e-mail.',
            ],
            'deactivation_steps' => [
                'Defina MAIL_MAILER=log no arquivo .env para parar de enviar e-mails reais.',
                'Execute php artisan config:clear para aplicar as mudanças.',
                'Os e-mails de verificação, redefinição de senha e convite deixarão de chegar.',
            ],
        ],
    ],
];
