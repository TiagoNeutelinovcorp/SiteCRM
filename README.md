# CRM — Semana 11 (completo)

CRM multi-tenant: Laravel 13 + Vue 3 + Inertia + **dark mode**.

## Conta de demonstração

| Campo | Valor |
|-------|-------|
| **Email** | `neutel@empresa.pt` |
| **Password** | `12345678` |

Conta alternativa: `comercial@empresa.pt` / `CrmDemo2026!`

URL Herd: `https://crm-project.test` (ou `composer run dev`)

## Funcionalidades implementadas

### Núcleo
- Entidades, Pessoas, Negócios (Kanban), Calendário (FullCalendar)
- Multi-tenant + policies + logs de auditoria
- **Dark mode** (toggle no header)

### Semana 11.2–11.3
- **Proposta por email** — upload no negócio, template editável, histórico na cronologia
- **Follow-up automático** — estado Follow Up, emails 2/2 dias, 10 templates, horário laboral, cancelar
- **Estatísticas de produtos** — filtros, export CSV, detalhe por produto

### Semana 11.4–11.5
- **Automações** — sem atividade X dias → evento no calendário + notificação
- **Cronologia completa** no negócio (atividades, emails, alterações) com filtros
- **Atividade rápida** no detalhe do negócio
- **Formulários públicos** — `/f/{slug}`, captcha, leads automáticos, embed iframe

### Semana 11.6–11.9
- **Chat IA** — perguntas em NL, streaming SSE, fallback sem API key
- **Agente comercial AI** — sugestões diárias, aceitar/adiar/arquivar
- **2FA** — Google Authenticator (ativar em Perfil → 2FA)

### Formulário público demo
`https://crm-project.test/f/contacto-web`

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm install && npm run build
composer run dev
```

## OpenAI (opcional)

```env
OPENAI_API_KEY=sk-...
OPENAI_MODEL=gpt-4o-mini
```

Sem chave, o chat usa respostas locais inteligentes + fallback.

## Tarefas agendadas

Com `composer run dev` (queue + scheduler) ou cron:

- Follow-ups: de hora em hora
- Automações: 08:00
- Agente AI: 07:00
