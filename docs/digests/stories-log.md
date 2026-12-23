---
title: "Story condensate"
type: digest
status: active
qmd: "story chiuse condensate decisione esito log"
---

# Story condensate

Voci condensate per il tetto di 100 `.md` (ADR Xot 0045). Testo integrale: `git show a2f8332338d1:docs/<file>` nel repo del pacchetto (serve la storia: `git fetch --unshallow`).

## Config del tenant ignorata via web (symlink eu/fixcity) e pulizia del log errori

`stories/0018-symlinked-tenant-config-ignored-on-web.story.md` · done · 2026-11-12

**Context and Problem Statement**

**Decision Drivers**

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

**Considered Options**

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

**Decision Outcome**

**Sintomo**

`GET /it/tickets/1` da utente loggato: 500 `Table 'fixcity_data.ticket_subscribers' doesn't exist (Connection: user, Database: fixcity_data)`.
Da CLI la connessione `user` era corretta (`fixcity_user`): il guasto c'era solo nelle richieste web.

**Causa radice**

1. Via web `SERVER_NAME=fixcity.eu` -> tenant `eu/fixcity`; da CLI `APP_URL=http://fixcity.local` -> `local/fixcity`.
2. `config/eu/fixcity` e' un **symlink** a `config/local/fixcity`. `LoadConfiguration` usa Symfony Finder, che **non […]

## Tenant: riduzione uso mixed dove il tipo reale e' noto

`stories/0019-tenant-mixed-type-reduction.story.md` · done · 2026-09-04

**Context and Problem Statement**

**Decision Drivers**

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

**Considered Options**

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

**Decision Outcome**

**Contesto**

Convenzione di progetto: "cerchiamo di non usare mixed, quando lo troviamo cerchiamo di
sostituirlo con qualcosa di adeguato" — best-effort, non copertura al 100%.

Al `git status --short` di apertura, `Modules/Tenant` risultava gia' con ~80 file
modificati da una sessione concorrente (riordino docs/README, whitespace, non tipizzazione).
Per la regola "non sovrascrivere il lavoro in corso di un'altra sessione" e "commit solo dei
file che modifichi tu", l'intervento e' stato limitato ai file puliti in git status
all'apertura del task.

**Cosa e' stato fatto […]**

## Tenant: eliminazione app/Services, conversione a QueueableAction

`stories/0020-tenant-services-to-actions.story.md` · done · 2026-09-04

**Context and Problem Statement**

**Decision Drivers**

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

**Considered Options**

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

**Decision Outcome**

**Contesto**

Regola di progetto: "RELIGION, NO EXCEPTIONS" —
`bashscripts/ai/wiki/rules/actions-business-logic.md`. Nessuna classe `app/Services/*Service`
per business logic; tutto va in `app/Actions/**` come
`Spatie\QueueableAction\QueueableAction` con un singolo `execute(...)`. Una classe senza
un vero `execute()` non vive comunque in `Actions/`: va spostata altrove (Adapters,
Contracts, Datas) — o rimossa se e' morta.

`Modules/Tenant/app/Services/` conteneva 7 file. Questo documento registra la
classificazione file-per-file (Kind A = god-service facade da smontare in Action […]

## XotBaseResourceTable model audit - Tenant/DomainsTable

`stories/0022-xotbaseresourcetable-model-audit-batch-tenant-limesurvey-lang-ai.story.md` · done · 2026-09-26

**Scope**: `app/Filament/Resources/DomainResource/Tables/DomainsTable.php` (batch cross-modulo Tenant/Limesurvey/Lang/AI, audit `protected static string $model` + colonne).

**Trovato**: il file aveva gia' `protected static string $model = Domain::class;` (con `use Modules\Tenant\Models\Domain;` corretto), coerente con `protected static ?string $model = Domain::class;` dichiarato nella Resource sorella `app/Filament/Resources/DomainResource.php` — nessuna correzione necessaria (probabile esito di un batch parallelo precedente sullo stesso audit). […]
