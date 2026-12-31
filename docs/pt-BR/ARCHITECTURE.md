# Arquitetura: monólito modular

Um único app Laravel implantável, organizado por funcionalidade e não por camada técnica. Cada funcionalidade fica em `app/Modules/<Módulo>`, no namespace `App\Modules\<Módulo>` (já coberto pelo mapeamento PSR-4 de `App\`).

## Estrutura de um módulo

```
app/Modules/<Módulo>/
├── Actions/          lógica de negócio com uma única responsabilidade
├── Concerns/         traits compartilhadas pelos requests do módulo
├── Console/Commands/ comandos artisan
├── Enums/
├── Http/
│   ├── Controllers/  (Admin/ para as telas do painel administrativo)
│   ├── Requests/
│   └── Resources/
├── Listeners/
├── Models/
├── Notifications/
├── Policies/
├── Providers/        <Módulo>ServiceProvider: policies, listeners, comandos
├── Routes/           web.php e/ou admin.php
└── Services/         apenas integrações externas
```

Só existem as pastas que o módulo precisa.

## Módulos

| Módulo         | Responsabilidade                                                                                               |
| -------------- | -------------------------------------------------------------------------------------------------------------- |
| Shared         | Controller base e enums transversais. Não depende de nenhum outro módulo.                                      |
| Users          | Model e papéis de usuário, gestão de usuários no admin, configurações de perfil e segurança.                   |
| Auth           | Integração com o Fortify, login com Google, início de sessão.                                                  |
| Teams          | Times, membros, convites e troca do time atual.                                                                |
| Billing        | Planos, assinaturas, checkout e portal da Stripe, faturas, falhas de pagamento, planos e assinaturas no admin. |
| Notifications  | Notificações no app e alertas do sistema.                                                                      |
| EmailTemplates | Catálogo de templates de e-mail, pré-visualização e envio de teste.                                            |
| ErrorLogs      | Registro e agrupamento de erros e telas de logs de erro no admin.                                              |
| Integrations   | Status e requisitos das integrações exibidos no admin.                                                         |
| Locale         | Idiomas suportados e escolha do idioma.                                                                        |

## Ligações

- `bootstrap/providers.php` registra o provider de cada módulo.
- `routes/web.php` e `routes/admin.php` incluem o `Routes/web.php` / `Routes/admin.php` de cada módulo. Prefixo, nome e autorização do admin são definidos uma única vez em `routes/admin.php`.
- Policies, listeners e comandos são registrados no provider do módulo (não há descoberta automática fora de `app/`).
- Os models apontam para a factory com `#[UseFactory]`; as factories continuam em `database/factories`.
- Middlewares HTTP transversais ficam em `app/Http/Middleware`.

## Regras

- Controllers chamam Actions; Actions e Models nunca usam a camada HTTP.
- Um módulo pode usar Actions, Models e Enums de outro módulo, nunca as classes Http dele.
- Uma nova funcionalidade vira um novo módulo, seguindo a estrutura acima e registrado em `bootstrap/providers.php` e nos arquivos de rotas.
- As regras são verificadas por `tests/Arch/ModulesTest.php`.
