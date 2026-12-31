# laravel-vue-boilerplate-claude

[English](../../README.md) | **Português**

> **Este é um boilerplate.** É um ponto de partida para novos projetos Laravel + Vue, multilíngue de fábrica (inglês, espanhol e português do Brasil) e pronto para desenvolvimento com o Claude Code. Não é uma aplicação pronta.

## Objetivo

A ideia deste boilerplate é produzir **código limpo**, com **manutenção facilitada** e **autogerenciado com IA**:

- **Código limpo:** convenções rígidas (Actions com uma única responsabilidade, SOLID, DRY, tipagem estrita, nomes descritivos) deixam o código previsível e fácil de ler.
- **Manutenção facilitada:** arquitetura simples, testes obrigatórios e verificações automáticas na pipeline evitam regressões e mantêm o padrão ao longo do tempo.
- **Autogerenciado com IA:** as regras do projeto ficam documentadas no `CLAUDE.md` e no `AGENTS.md`, para que agentes de IA como o Claude Code escrevam, revisem e mantenham o código seguindo sempre os mesmos padrões.

## O que está incluído

- **Backend:** Laravel 13, PHP 8.5, autenticação com Fortify (login, cadastro, redefinição de senha, verificação de e-mail, 2FA e passkeys)
- **Frontend:** Vue 3, Inertia v3, TypeScript, Tailwind CSS v4, Wayfinder
- **Multilíngue:** inglês, espanhol e português do Brasil, com seletor de idioma na página inicial, nas telas de autenticação e no painel. O padrão é o inglês (`APP_LOCALE=en`) e as traduções ficam em `lang/en`, `lang/es` e `lang/pt_BR`
- **Qualidade:** tipagem estrita em todos os arquivos PHP, Pint, PHPStan (Larastan nível 7), Pest e `vp check` no frontend
- **CI:** workflow do GitHub Actions que roda todas as verificações e testes a cada push na `main` e em pull requests
- **Pronto para o Claude Code:** regras do projeto em `CLAUDE.md` e diretrizes do Laravel Boost em `AGENTS.md`

## Primeiros passos

```bash
composer setup
composer dev
```

O `composer setup` instala as dependências, cria o `.env`, gera a chave da aplicação, roda as migrations e faz o build do frontend.

## Scripts

| Comando             | Descrição                                                 |
| ------------------- | --------------------------------------------------------- |
| `composer dev`      | Inicia o ambiente de desenvolvimento                      |
| `composer lint`     | Formata o código PHP com o Pint                           |
| `composer test`     | Roda Pint, PHPStan e a suíte de testes                    |
| `composer ci:check` | Roda todas as verificações executadas pela pipeline de CI |
| `npm run check:fix` | Formata e faz o lint do código do frontend                |

## Convenções

Todas as convenções são obrigatórias e estão descritas no [guia de contribuição](../../CONTRIBUTING.md#conventions), em inglês (e no `CLAUDE.md`, para agentes de IA). Em resumo:

- Código em inglês. Português só é permitido em textos exibidos ao usuário, armazenados em `lang/{en,es,pt_BR}/messages.php` e `lang/{en,es,pt_BR}/errors.php`, sempre nos três idiomas.
- O app é um monólito modular: cada funcionalidade fica em `app/Modules/<Módulo>` e os módulos só conversam entre si por Actions, Models e Enums. Veja a [arquitetura](ARCHITECTURE.md).
- A lógica de negócio fica em Actions com uma única responsabilidade. Services são apenas para integrações externas. Controllers não têm lógica de negócio.
- Form Requests e API Resources são obrigatórios, e listagens são sempre paginadas.
- `declare(strict_types=1)` e tipagem completa em todo o código. Nenhum comentário no código.
- Testes de funcionalidade e unitários são obrigatórios para toda mudança de comportamento.

## Iniciando um novo projeto

1. Copie ou clone este boilerplate.
2. Renomeie o pacote no `composer.json` e defina o `APP_NAME` no `.env`.
3. Substitua este README pela documentação do seu projeto.

## Contribuindo

Contribuições são bem-vindas! Leia o [guia de contribuição](../../CONTRIBUTING.md) e o [código de conduta](../../CODE_OF_CONDUCT.md) antes de abrir uma issue ou pull request. Para reportar uma vulnerabilidade, siga a [política de segurança](../../SECURITY.md). Esses documentos estão em inglês.

## Licença

Este projeto é software open source licenciado sob a [Licença MIT](../../LICENSE).

## Créditos

Criado e mantido por [Diogo Lima](https://github.com/eidiogolima).
