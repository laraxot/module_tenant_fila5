# domain-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/README.md`

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-19
qmd: "README"
issues:
  - "https://github.com/laraxot/module_tenant_fila5/issues/1"
discussions:
  - "https://github.com/laraxot/platform/discussions/304"
title: "Tenant — Multi-Tenancy"
description: "Modulo per il multi-tenancy, isolamento dati per tenant"
module: "Tenant"
alias: "tenant"
version: "1.0.0"
priority: 2
active: true
status: "core-multi-tenancy"
author: "Team Laraxot"
license: "Proprietary"
php_version: "^8.1"
core_version: "10.0"
dependencies: ["Xot", "User"]
extends: []
extended_by: 0
documentation_date: "2026-05-27"
---

# Tenant — Multi-Tenancy

## Scopo

Tenant è il modulo che gestisce il multi-tenancy dell'ecosistema. Il modello `Tenant` ha `slug`, `domain`, `database`, `settings` e una relazione `users()` (`HasMany`); la relazione molti-a-molti utente↔tenant passa dal pivot `TenantUser` del modulo User. È il layer che permette a più organizzazioni di coesistere in un'unica installazione.

## Religione

- **"Un database per tenant o row-level security"**: due politiche accettate, ma **mai mixate**
- **"Tenant è una primitiva, non un dettaglio"**: ogni modulo deve essere tenant-aware
- **"HasTenants trait su BaseUser"**: la relazione è nel trait, non in ogni modulo
- **"Salvataggio config con Action"**: `SaveTenantConfigAction` è il punto unico
- **"XotBase come fondamento"**: ogni risorsa tenant estende `XotBaseResource`

## Filosofia

Tenant crede che **l'isolamento dei dati sia un diritto, non un optional**. Ogni tenant ha la sua configurazione, le sue risorse, la sua sicurezza. Il sistema è progettato per **scalare orizzontalmente** aggiungendo tenant senza modificare il codice.

## Politica

- **Pivot `TenantUser`** (modulo User): `tenant_id`, `user_id`
- **`SaveTenantConfigAction`**: unico punto per salvare config tenant
- **`HasTenants` trait**: relazione `tenants()` su `BaseUser`
- **Slug + domain**: identificazione tenant tramite slug o dominio
- **`BaseTenant::$connection`**: supporto per database separati

## Zen

> **"Il tenant è un confine. Il confine è una promessa. La promessa è la privacy."**

Lo Zen di Tenant è l'**isolamento**. I dati di un tenant non possono mai essere visti, modificati o cancellati da un altro tenant. È una promessa architetturale, non una feature.

## Perché esiste

Le applicazioni SaaS moderne hanno bisogno di multi-tenancy per servire più clienti con un'unica installazione. Tenant esiste per **gestire questa complessità** in modo standardizzato.

## Cosa Mancherebbe (Gap Analysis)

| Gap | Severità | Suggerimento |
|-----|----------|--------------|
| Manca tenant impersonation | Alta | Aggiungere `ImpersonateTenantAction` |
| Nessun sistema di tenant billing | Alta | Integrare con `Billing` per fatturazione per tenant |
| Manca tenant backup isolato | Media | Aggiungere `TenantBackup` con restore selettivo |
| Nessun sistema di tenant analytics | Media | Aggiungere `TenantAnalytics` per usage tracking |
| Manca cross-tenant reporting | Bassa | Aggiungere `CrossTenantReport` per admin globali |

---

*Documento generato secondo le convenzioni del progetto — modulo `Tenant` — data 2026-05-27*

## Come funziona (verificato sul codice)

- **Risoluzione del tenant**: `Actions/GetTenantNameAction` legge `SERVER_NAME` (o l'header Host, o `app.url`),
  inverte il dominio (`foo.example.com` → `com/example/foo`) e cerca la cartella in `config/`;
  i symlink sono risolti al path reale. Fallback: `localhost`.
- **Config del tenant**: `Actions/Config/GetTenantConfigValueAction` unisce la config base con quella del tenant;
  `Actions/Config/SaveTenantConfigAction` e' il punto unico di scrittura.
- **Database**: `Providers/TenantServiceProvider::registerDB()` crea una connessione per ogni modulo copiando la default
  e la **alias sulla stessa istanza** della default (una sola sessione/transazione); le connessioni dichiarate
  esplicitamente nella config del tenant restano separate.
- **Modelli**: il modello `Tenant` del modulo ha `users()` come `HasMany`; la relazione `tenants()` e la classe
  astratta `BaseTenant` stanno nel modulo **User** (`Models/Traits/HasTenants`, `Models/BaseTenant`).

## Indice della documentazione

Questo README e' l'**unico indice** della cartella `docs/` (rimossi `index.md`, `INDEX.md`, `00-index.md`,
`index-generated.md`: duplicati o generati).

- [Scopo del modulo](./purpose.md)
- [BMAD](product-stories-01.md) · [Audit](./bmad/audit.md) · [Piano di miglioramento](./bmad/piano-miglioramento.md)
- [ECC](domain-01.md)
- [Regole](./rules-index.md)
- [Story](./stories/) · [Audit qualita' corrente](product-stories-01.md)
- [Wiki](./wiki/)
- [Standard config database](./database-config-standard.md) · [Dati dell'ente](./ente-data.md) · [Test del modulo](./testing.md)
- [BMAD](product-stories-01.md) · BMAD index · [CHANGELOG BMAD](./bmad/CHANGELOG.md)
- [ADR](decisions-01.md) · [Contratti](contracts-01.md) · [ECC](domain-01.md)
- [Story](./stories/) · [Audit qualita' corrente](product-stories-01.md)
- [Wiki](./wiki/) · [Roadmap](product-stories-01.md) · [Manuale utente](manuals-extended-01.md)

Regole sui nomi: kebab-case, **nessuna data nel nome** di file o cartelle (la data va nel frontmatter).

## Raccolte tematiche

- [Conoscenza](domain-01.md) · 8 fonti


---

## Fonte: `docs/digests/aliases-removed.md`

---
title: "Alias/superseded rimossi"
type: digest
status: active
qmd: "digest ceiling 100 aliases-removed"
---

# Alias/superseded rimossi

Rimossi 1 stub alias/superseded:

- `bmad/api.md`


---

## Fonte: `docs/digests/documenti-condensati.md`

---
title: "Documenti condensati"
type: digest
status: active
qmd: "documenti condensati tetto 100 md"
---

# Documenti condensati

Voci condensate per il tetto di 100 `.md` (ADR Xot 0045). Testo integrale: `git show a2f8332338d1:docs/<file>` nel repo del pacchetto (serve la storia: `git fetch --unshallow`).

## Untitled Concept

`wiki/_templates/concept.md` · {{date}}

**Summary**

_One-sentence description of this concept._

**Context**

_Why this concept exists, what problem it addresses._

**Details**

_Main content explaining the concept with examples and code snippets._

**Implementation**

_How this concept is implemented in our codebase (with file references)._

**Benefits**

- Benefit 1
- Benefit 2

**Related Concepts**

- [[related-concept-1]]
- [[related-concept-2]]
- docs/wiki/concepts/project-concept


## Entity Name

`wiki/_templates/entity.md` · {{date}}

**Summary**

_One-sentence description of this entity (person, organization, module, etc.)._

**Type**

_Person | Organization | Module | Technology_

**Description**

_Detailed description of the entity._

**Role in Project**

_How this entity relates to the project, what role it plays._

**Key Contributions**

- Contribution 1
- Contribution 2

**Related Pages**

- [[concept-related-1]]
- [[decision-related-2]]


## Source Title

`wiki/_templates/source.md` · {{date}}

**Source**

- **URL**: _[original URL if applicable]_
- **Author**: _Author name_
- **Date**: _Publication date_
- **Type**: _Article | Paper | Documentation | Book Chapter_

**Summary**

_2-3 sentence summary of what this source covers._

**Key Takeaways**

1. **Takeaway 1**: Brief explanation
2. **Takeaway 2**: Brief explanation
3. **Takeaway 3**: Brief explanation

**Key Concepts Extracted**

- [[concept-1]] - Concept created/updated from this source
- [[concept-2]] - Concept created/updated from this source

**Relevant Quotes**

> "Important quote from source" (Section/Paragraph)

**Notes […]**


---

## Fonte: `docs/digests/overflow-history.md`

---
created: 2026-11-30
updated: 2026-12-16
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 29 file oltre target 100.

### `_integration/to-integrate-1.md` — to_integrate

# to_integrate

<!-- Contenuto migrato da _docs/to_integrate.txt -->

https://filamentphp.com/plugins/andrew-wallo-companies

### `_integration/to-integrate_1.md` — to-integrate_1


See canonical documentation: ../../../../Themes/docs/shared-components/to-integrate-Modules.md

### `stories/0001-phpstan-l10-tenant-sushi-fixes.story.md` — BMAD Story 8.2: PHPStan L10 Tenant Module (81 errors → 0)

# BMAD Story 8.2: PHPStan L10 Tenant Module (81 errors → 0)

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `custom-404-page.md` — custom-404-page


See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep

### `en/archive/tutorial-video.md` — tutorial-video

https://www.youtube.com/watch?v=_eyz7rvwLTQ

### `filament-resources-1.md` — Linee Guida per Filament Resources

# Linee Guida per Filament Resources

## Regole Generali

### Form Schema
- Il metodo `getFormSchema()` DEVE restituire un array con chiavi di tipo stringa
- NON utilizzare indici numerici nell'array restituito
- Ogni campo del form deve avere un ID univoco come chiave stringa

Esempio corretto:
```php
public static function getFormSchema(): array
{
    return [
        'title' => TextInput::make('title')
            ->required(),
        'description' => TextArea::make('description')
            ->nullable(),
    ];
}

### `filament-resources_1.md` — filament-resources_1


See canonical documentation: ../../../Themes/docs/shared-components/filament-resources-1.md

### `it/archive/project-configurations.md` — Configurazione progetti {#configurazione-progetti}


# Configurazione progetti {#configurazione-progetti}

Con lo stessa struttura è possibile avere varie configurazioni per gestire più progetti.

## Cartella config {#cartella-config}

Dentro la cartella laravel\config ci sono tutte le configurazioni, organizzate in base all'url utilizzato.

L'organizzazione delle cartelle segue l'ordine del dominio, esempio:

se volessi configurare il dominio https://mio_dominio.com/, dentro la cartella laravel\config dovrei creare:

una cartella nominata **com**,

dentro la cartella com un altra cartella nominata **mio_dominio**.

quindi tutti i file di configurazione che interessano al progetto che verrà pubblicato a dominio https://mio_dominio.com/ si troveranno dentro la cartella **laravel/config/com/mio_dominio"**

### `it/config/archive/modules-statuses.md` — modules-statuses

{
    "Notify": true,
    "Ptv": true,
    "Tenant": true,
    "UI": true,
    "User": true,
    "Xot": true,
    "Incentivi": true
}

### `it/config/archive/morph-map.md` — morph-map

<?php



return ['user' => \Modules\Xot\Datas\XotData::make()->getUserClass()];

### `lang-link-1.md` — Collegamento alle Traduzioni del Modulo Tenant

# Collegamento alle Traduzioni del Modulo Tenant

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/docs/).

Consulta la documentazione delle traduzioni:
- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../Lang/docs/).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link.md
* [lang-link.md](../../../Chart/docs/lang-link.md)
* [lang-link.md](../../../Reporting/docs/lang-link.m

### `laravel-13-upgrade.md` — Upgrade Laravel 13 - Tenant 🐄✨

# Upgrade Laravel 13 - Tenant 🐄✨

## 🎯 Visione Architetturale
L'upgrade a Laravel 13 per il modulo **Tenant** non è un mero aggiornamento tecnico, ma un atto di purificazione zen. Seguendo i dettami della **Super Mucca**, ogni riga di codice è stata meditata per raggiungere la massima indipendenza.

## 🧘 Principi Applicati
1.  **Isolamento (SOLID)**: Il modulo dichiara ora esplicitamente le proprie dipendenze, riducendo l'accoppiamento con il core.
2.  **Semplicità (KISS)**: Rimossi i wrapper obsoleti e le dipendenze ridondanti.
3.  **Memoria (Documentation)**: Questo documento funge da memoria persistente dell'evoluzione del modulo.

## 🛠️ Modifiche Eseguite
- [x] **PHP ^8.4**: Allineamento ai requisiti di Laravel 13.
- [x] **composer.json**: Aggiornato con `laravel/framework: ^13.0` e `n

### `mcp-server-recommended-1.md` — MCP Server Consigliati per il Modulo Tenant

# MCP Server Consigliati per il Modulo Tenant

## Scopo del Modulo
Gestione multi-tenant, isolamento dati e provisioning tenant.

## Server MCP Consigliati
- `filesystem`: Per gestione file e configurazioni tenant.
- `fetch`: Per provisioning e sincronizzazione dati tra tenant.
- `memory`: Per stato temporaneo e sessioni tenant.

## Configurazione Minima Esempio
```json
{
  "mcpServers": {
    "filesystem": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-filesystem"] },
    "fetch": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-fetch"] },
    "memory": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-memory"] }
  }
}
```

### `mcp-server-recommended_1.md` — mcp-server-recommended_1


See canonical documentation: ../../../Themes/docs/shared-components/mcp-server-recommended-1-Modules.md

### `module-tenant-1.md` — Modulo Tenant

# Modulo Tenant

## Informazioni Generali
- **Nome**: `laraxot/module_tenant_fila3`
- **Descrizione**: Modulo per l'architettura multi-tenant che permette a una singola istanza dell'applicazione di servire più tenant
- **Namespace**: `Modules\Tenant`
- **Repository**: https://github.com/laraxot/module_tenant_fila3

## Service Providers
1. `Modules\Tenant\Providers\TenantServiceProvider`
2. `Modules\Tenant\Providers\Filament\AdminPanelProvider`

## Struttura
```
app/
├── Filament/       # Componenti Filament
├── Http/           # Controllers e Middleware
├── Models/         # Modelli del dominio
├── Providers/      # Service Providers
└── Services/       # Servizi tenant

### `rector-conflict-resolution-1.md` — Risoluzione conflitto git su rector.php

# Risoluzione conflitto git su rector.php

## Problema
Sono presenti marker di conflitto git nel file `rector.php` del modulo Tenant. Le differenze riguardano principalmente:
- L'importazione di classi Rector e SetList
- La configurazione dei set di regole e funzioni di configurazione

## Analisi
- La versione più aggiornata e compatibile con Rector >= 0.13 prevede l'uso di `SetList` e `LaravelSetList`.
- Alcune versioni legacy fanno riferimento a `Rector\Core\Configuration\Option` e set obsoleti.
- La configurazione deve essere coerente con la struttura dei path e delle regole realmente supportate dal modulo e dalle dipendenze.

## Scelta
- Verrà mantenuta la versione che utilizza `SetList` e `LaravelSetList`, eliminando riferimenti legacy e duplicazioni.
- Verrà verificata la sintassi e 

### `rector-conflict-resolution_1.md` — rector-conflict-resolution_1


See canonical documentation: ../../../Themes/docs/shared-components/rector-conflict-resolution-1.md

### `risoluzione-conflitti-1.md` — Risoluzione Conflitti nel Modulo Tenant

# Risoluzione Conflitti nel Modulo Tenant

Questo documento descrive i conflitti Git risolti nel modulo Tenant, con particolare attenzione ai file critici e alle strutture di namespace.

> Per una panoramica completa della risoluzione dei conflitti in tutto il progetto, consulta il [documento principale sulla risoluzione dei conflitti](/docs/conflict_resolution_ui_tenant.md).

## Panoramica

Questo documento traccia la risoluzione dei conflitti git nel modulo Tenant, identificati il 30/07/2023.
I conflitti sono stati identificati nei seguenti file:

1. `rector.php`
2. `app/Filament/Resources/DomainResource.php`
3. `app/Filament/Resources/DomainResource/Pages/CreateDomain.php`
4. `app/Filament/Resources/DomainResource/Pages/EditDomain.php`
5. `app/Models/Domain.php`
6. `app/Models/Traits/Su

### `stories/0010-create-json-max-oneliner.story.md` — Story 7.5 — CreateJsonFileByRecordAction: one-liner `$max`

# Story 7.5 — CreateJsonFileByRecordAction: one-liner `$max`

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `stories/0018-symlinked-tenant-config-ignored-on-web.story.md` — Config del tenant ignorata via web e pulizia del log

# Config del tenant ignorata via web e pulizia del log

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `stories/0019-tenant-mixed-type-reduction.story.md` — Tenant: riduzione uso mixed dove il tipo reale e' noto

# Tenant: riduzione uso mixed dove il tipo reale e' noto

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `stories/0020-tenant-services-to-actions.story.md` — Tenant: eliminazione app/Services, conversione a QueueableAction

# Tenant: eliminazione app/Services, conversione a QueueableAction

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `stories/0021-testing-content-isolation.story.md` — Isolamento dei contenuti tenant nei test

# Isolamento dei contenuti tenant nei test

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `stories/0022-xotbaseresourcetable-model-audit-batch-tenant-limesurvey-lang-ai.story.md` — XotBaseResourceTable model audit - Tenant/DomainsTable

# XotBaseResourceTable model audit - Tenant/DomainsTable

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `stories/dcp-251-tenant-test-rossi-e-skipped.story.md` — DCP-251: Tenant, test rossi e skipped misurati a runtime


# DCP-251: Tenant, test rossi e skipped misurati a runtime

Fase BMAD: correzione alla sorgente e verifica. PHPStan su `Modules` era a zero (DCP-240) ma cinque file test del modulo Tenant fallivano o saltavano a runtime. Misura con il runner protetto, un file alla volta.

## Scopo di ogni test e causa radice

| File | Cosa doveva garantire | Causa radice | Condivisa? |
|---|---|---|---|
| `Unit/Traits/SushiToCsvTest.php` | `SushiToCsv` legge le righe da un CSV risolto da `GetTenantFilePathAction`, le espone a Eloquent (`where`, `find`) e lancia se il file manca | Nel `beforeEach` `CatalogSushiCsvModel::flushEventListeners()` era la prima riga, prima di installare il mock. `flushEventListeners()` fa `new static`; il boot di Sushi (`whenBooted` poi `migrate()` poi `getRows()`) legge il CSV 

### `traits/archive/sushi_to_json.md` — sushi_to_json



### `wiki/concepts/lowercase-database-factories-directory.md` — Directory database lowercase — factories


# Directory database lowercase — factories

Il modulo Tenant usa **solo** cartelle `database/` in minuscolo, allineate a Laravel e `composer.json` PSR-4.

## Regola

| Canonico | Vietato |
|----------|---------|
| `database/factories/` | `database/Factories/`, `database/Factories_/`, `database/Factories_old/` |
| `database/seeders/` | `database/Seeders/` |
| `database/migrations/` | `database/Migrations/` |

Regola progetto: [modules-structure-rules.md#database-folder-lowercase-rule](../../../../../../bashscripts/ai/wiki/concepts/modules-structure-rules.md#database-folder-lowercase-rule).

## Perché `Factories_/` non deve esistere

- Suffisso `_` o `_old` = copia stale, spesso in `.gitignore` ma ancora su disco → confusione su quale factory sia attiva.
- `composer.json` del modulo mappa `

### `wiki/concepts/visual-testing-playwright-puppeteer.md` — Visual Testing con Playwright e Puppeteer — Modulo Tenant


# Visual Testing con Playwright e Puppeteer — Modulo Tenant

## Panoramica

Il testing visivo (visual regression testing) permette di rilevare cambiamenti UI non intenzionali confrontando screenshot di riferimento con screenshot attuali.

Per la policy di collocazione dei test: vedi [Playwright Testing Policy](../../../../../../bashscripts/ai/wiki/concepts/visual-browser-tooling.md#playwright-testing-policy).

## Collocazione Test

I test Playwright del modulo Tenant appartengono a:

```
laravel/Modules/Tenant/tests/Playwright/
```

## Playwright vs Puppeteer

| Criterio | Playwright | Puppeteer |

### `wiki/memories/github-remote-collision-wrong-base.md` — Collisione Git: entrambe le parti sbagliate (Tenant)


# Collisione Git: entrambe le parti sbagliate (Tenant)

## Errore

In `docs/code-quality-improvement-report.md` un conflitto Git aveva:

- HEAD → `laraxot/<nome repository>`
- other → `laraxot/<nome repository>`

**Entrambi errati.** Il remote del modulo è:

```bash
cd laravel/Modules/Tenant && git remote -v
# laraxot → git@github.com:laraxot/module_tenant_fila5.git
```

## Perché è grave

1. Scegliere «current» o «incoming» **non basta**: può essere falso vs falso.


---

## Fonte: `docs/digests/stories-log.md`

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


---

## Fonte: `docs/ecc/00-index.md`

---
title: "ECC — indice operativo Tenant"
type: index
status: in-progress
updated: 2026-11-16
module: Tenant
qmd: "indice ECC Tenant audit checklist verification gates"
---

# Indice ECC — Tenant

Collega le verifiche ECC al workflow PTVX (BMAD → lock → fix → PHPStan/Pest → docs).

- [Audit ECC](domain-01.md) — mappa finding → capability ECC.
- [Audit BMAD profondo](../bmad/audits/tenant-audit.md) — SSoT dei finding.
- [Indice BMAD](product-stories-01.md)

| Controllo | Stato | Evidenza |
|---|---|---|
| Inventario statico | verificato | [audits/tenant-audit.md](../bmad/audits/tenant-audit.md) |
| PHPStan | 0 su tree Modules (2026-11-16) | comando in audit |
| Pest | pending | ambiente testing |
| Security review | pending | story figlie P0/P1 |
| Docs pack | aggiornato | questo indice + audit ECC |

Dettaglio: [tenant-ecc-audit.md](domain-01.md)
title: "Indice ECC — Tenant"
type: index
status: active
updated: 2026-11-16
module: Tenant
qmd: "indice ECC Tenant audit checklist"
---

# Indice ECC — Tenant

- [Audit ECC](domain-01.md) — mappa finding → capability ECC.
- [Audit BMAD profondo](../bmad/audits/tenant-audit.md) — SSoT dei finding.
- [Indice BMAD](product-stories-01.md)

Contratto globale: `laravel/Modules/Xot/docs/ecc/00-index.md`.


---

## Fonte: `docs/ecc/tenant-ecc-audit.md`

---
title: "ECC audit operativo — Tenant"
type: ecc-audit
status: review
updated: 2026-11-16
module: Tenant
tags: [tenant, ecc, audit, security]
created: 2026-11-16
issues:
  - "https://github.com/laraxot/module_tenant_fila5/issues/1"
discussions:
  - "https://github.com/laraxot/platform/discussions/304"
qmd: "ECC audit Tenant verification security testing laravel php-reviewer security-reviewer database-reviewer architect tenant isolation Host TrustHosts policy password"
---

# Audit ECC — Tenant

Mappa finding → capability ECC. Dettaglio: [../bmad/audits/tenant-audit.md](../bmad/audits/tenant-audit.md). Indice: [00-index.md](domain-01.md).

## Contratto PTVX

ECC non sostituisce AGENTS.md/BMAD. Ogni finding: story BMAD, lock, fix causa,
PHPStan + Pest, aggiornamento docs/QMD.

## Finding per capability

| Capability ECC | Esito | Finding | Azione |
|---|---|---|---|
| `security-reviewer` | 3 P1 | TEN-P1-01 Host non fidato; TEN-P1-02 bypass `tenant::admin`; TEN-P1-03 password in chiaro | Epic A, B, C |
| `php-reviewer` | OK | `strict_types` ovunque, 0 raw SQL, 0 label hardcoded, PHPStan 0 | — |
| `database-reviewer` | P2 | `tenant_id` senza FK né global scope su settings/subscriptions; colonna password `string` | Epic C, D (migrazioni solo additive) |
| `architect` | P2 | `SushiToJson` vs `SushiToJsons` duplicati; test in namespace di produzione; due model `Tenant` (Tenant/User) | Epic D |
| `doc-updater` | P2 | 18 collisioni di maiuscole, 40 citazioni di `TenantService::` inesistente | Epic E |
| `tdd-guide` | P2 | nessun test sul perimetro `tenant::admin`; 10 test "coverage" | Epic B |

## Checklist

- [ ] `clean-code`: DRY/KISS, Actions su Services, niente wrapper inutili
- [ ] `security-review`: policy, mass assignment, export, log, privacy, tenant
- [ ] `laravel-verification`: route, config, migration additive, container
- [ ] `verification-loop`: PHPStan level max + Pest mirato
- [ ] `tdd-workflow`: regressione sui finding P1
- [ ] `documentation-sync`: story + indici + qmd
- [ ] `context-engineering`: QMD/graphify prima; registrare il perché dopo

## Input misurato (2026-11-16)

| Voce | N |
|---|---:|
| app PHP | 56 |
| test | 65 |
| resources | 1 |
| actions | 19 |
| services | 0 |
| policy | 2 |

## Gate

- PHPStan `Modules/Tenant`: 0 errori (2026-11-16).
- Pest: skip documentato (DB test non raggiungibile, bootstrap bloccato). Nessun comando distruttivo.

## Regole PTVX applicate

Azioni al posto dei service, base Xot, nessuna label hardcoded, array PHP una chiave per riga, dati sacri (solo migrate additivo).

## Anti-pattern vietati

- baseline/`@phpstan-ignore` senza motivazione
- test svuotati per silenziare errori
- migrate:fresh / RefreshDatabase / --force
- docs con date nel nome file
- comportamento o screenshot inventati

## Riferimenti

- [00-index](domain-01.md)
- [BMAD audit](../bmad/audit.md)
qmd: "ECC audit Tenant php-reviewer security-reviewer database-reviewer architect tenant isolation Host TrustHosts policy password"
---

# Audit ECC — Tenant

Mappa finding → capability ECC. Dettaglio: [../bmad/audits/tenant-audit.md](../bmad/audits/tenant-audit.md). Indice: [00-index.md](domain-01.md).

| Capability ECC | Esito | Finding | Azione |
|---|---|---|---|
| `security-reviewer` | 3 P1 | TEN-P1-01 Host non fidato; TEN-P1-02 bypass `tenant::admin`; TEN-P1-03 password in chiaro | Epic A, B, C |
| `php-reviewer` | OK | `strict_types` ovunque, 0 raw SQL, 0 label hardcoded, PHPStan 0 | — |
| `database-reviewer` | P2 | `tenant_id` senza FK su settings/subscriptions; colonna password `string` | Epic C, D (migrazioni solo additive) |
| `architect` | P2 | `SushiToJson` vs `SushiToJsons` duplicati; test in namespace di produzione | Epic D |
| `doc-updater` | P2 | 18 collisioni di maiuscole, 40 citazioni di `TenantService::` inesistente | Epic E |
| `tdd-guide` | P2 | nessun test sul perimetro `tenant::admin`; 10 test "coverage" | Epic B |

## Gate

- PHPStan `Modules/Tenant`: 0 errori (2026-11-16).
- Pest: skip documentato (DB test non raggiungibile, bootstrap bloccato). Nessun comando distruttivo.

## Regole PTVX applicate

Azioni al posto dei service, base Xot, nessuna label hardcoded, array PHP una chiave per riga, dati sacri (solo migrate additivo).


---

## Fonte: `docs/html2pdf/index.md`

---
issues: []
discussions: []
title: "Html2Pdf - Panoramica e Installazione"
module: "Tenant"
type: concept
tags: [index]
created: 2026-07-14
updated: 2026-07-14
qmd: "index"
related:
  - "./phpstan-corrections-january.md"
---
# Html2Pdf - Panoramica e Installazione

Questa sezione fornisce una panoramica generale della libreria Html2Pdf, le novità dell'ultima versione, le istruzioni per l'installazione e l'architettura di integrazione nel progetto.

**Menu di Navigazione:**
*   [Utilizzo Base e Layout](./usage.md)
*   [Guida agli Stili](./styling.md)
*   [Funzionalità Avanzate](./advanced.md)
*   [Integrazione con Laravel e Best Practices](./laravel.md)
*   [Configurazione della Sicurezza](./security.md)

---

## 📋 Panoramica

**Html2Pdf** è una libreria PHP per convertire HTML in PDF, utilizzata in Laraxot/PTVX per generare documenti PDF da template Blade. Basata su TCPDF, supporta PHP 7.2-8.4.

**Repository:** https://github.com/spipu/html2pdf
**Licenza:** OSL-3.0

---

## 🆕 **Novità Versione 5.3.x (2025)**

### 🔒 **Security Service Avanzato**
Html2Pdf 5.3+ include un [servizio di sicurezza](./security.md) configurabile per proteggere da accessi non autorizzati.

### 📝 **Supporto Readonly Attributes**
Nuovo supporto per attributi `readonly` negli elementi input e textarea.

### 📄 **Classe html2pdf-same-page**
Previene la divisione di tabelle tra pagine multiple.

### 🎨 **CSS con Variabili di Pagina**
Utilizzo di `[[page_cu]]` nei nomi delle classi CSS.

### 🏷️ **Nuovi Tag HTML Supportati**
- `<strike>` - Testo barrato
- `<figure>` - Contenitori di figure

### 🔧 **Miglioramenti Tecnici**
- **PHP 8.4 Full Support**
- **TCPDF Updated**
- **Performance e Memory Usage migliorati**

---

## 🚀 Installazione e Configurazione

### Composer Installation
```bash
composer require spipu/html2pdf
```

### Dipendenze Richieste
```json
{
    "require": {
        "php": ">=7.2",
        "spipu/html2pdf": "^5.2",
        "tecnickcom/tcpdf": "^6.6"
    }
}
```

### Estensioni PHP Necessarie
```ini
extension=gd
extension=mbstring
```

---

## 🏗️ Architettura nel Progetto

### Struttura di Integrazione
```
Modules/Xot/
├── app/
│   ├── Actions/
│   │   ├── Pdf/
│   │   │   ├── GetPdfContentByRecordAction.php    # PDF da record
│   │   │   ├── ContentPdfAction.php               # PDF da HTML/view
│   │   │   ├── StreamDownloadPdfAction.php        # Download diretto
│   │   │   └── Engine/
│   │   │       ├── SpipuPdfByHtmlAction.php       # Engine spipu
│   │   │       └── SpatiePdfByHtmlAction.php      # Engine spatie
│   └── Datas/
│       └── PdfData.php                            # DTO PDF
```

### Engine Supportati
```php
enum PdfEngineEnum
{
    case SPIPU;    // spipu/html2pdf (default)
    case SPATIE;   // spatie/laravel-pdf (alternative)
}
```


---

## Fonte: `docs/license.md`

---
issues: []
discussions: []
title: "License"
module: "Tenant"
type: concept
tags: [license]
created: 2026-07-14
updated: 2026-07-14
qmd: "license"
related:
  - "./phpstan-corrections-january.md"
---
The MIT License (MIT)

Copyright (c) :vendor_name <author@domain.com>

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in
all copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
THE SOFTWARE.


---

## Fonte: `docs/llm-wiki/index.md`

---
issues: []
discussions: []
title: "Tenant Module Wiki Index"
module: "Tenant"
type: concept
tags: [index]
created: 2026-07-14
updated: 2026-07-14
qmd: "index"
related:
  - "./phpstan-corrections-january.md"
---
# Tenant Module Wiki Index

> **Module**: Tenant
> **Purpose**: Module-specific knowledge catalog
> **Created**: 2026-04-15

---

## Concepts

_No concept pages created yet_

## Entities

_No entity pages created yet_

## Sources

_No source summaries created yet_

## Patterns

_No pattern pages created yet_

## Decisions

_No architecture decision records yet_

## Troubleshooting

_No troubleshooting pages created yet_

---

## Statistics

- **Total Pages**: 0
- **Last Ingestion**: None yet
- **Last Lint**: None yet

## Project Wiki Cross-References

### Related Project Concepts

- [Laraxot Architecture](../../docs/wiki/concepts/laraxot-architecture.md)
- [Actions Over Services](../../docs/wiki/concepts/0017-actions-over-services.md)
- [PHPStan Level 10](../../docs/wiki/concepts/phpstan-level10.md)

## Module's Role in Project

_Tenant provides specific functionality for the Laraxot ecosystem._

See project wiki for cross-module integration.


---

## Fonte: `docs/outputs/README.md`

---
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
---

# LLM Wiki Outputs

[![Module](https://img.shields.io/badge/Module-LLM Wiki Outputs-8B0000.svg)]()
[![Laravel](https://img.shields.io/badge/Laravel-13-red?style=for-the-badge)](https://laravel.com/)](https://laravel.com/)
[![Filament](https://img.shields.io/badge/Filament-5-ffab00?style=for-the-badge)](https://filamentphp.com/)](https://filamentphp.com/)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge)](https://php.net/)](https://php.net/)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge)](https://php.net/)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue?style=for-the-badge)](https://www.php-fig.org/psr/psr-12/)](https://www.php-fig.org/psr/psr-12/)
[![Architecture](https://img.shields.io/badge/Architecture-Modular-purple?style=for-the-badge)](https://martinfowler.com/articles/paradigm-shifts.html)]()
]()

> **Core module for the FixCity Platform.**

## Perché esiste

Core module for the FixCity Platform.

## Superpoteri

- Modular component with XotBase patterns
- Professional-grade implementation
- Integrated with FixCity Platform

## Documentazione

| Lingua | Link |
|--------|------|
| 🇮🇹 Presentazione | Questo file (`README.md`) |
| 🇬🇧 Business card | [docs/readme-en.md](./docs/readme-en.md) |
| 📚 Wiki tecnica | [./docs/wiki/](./docs/) |

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
**Modulo** `Tenant` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5


---

## Fonte: `docs/resolve-tenant-config-console-debate.md`

# ResolveTenantConfigValueAction - Console Check Debate

**Status**: 🔥 FURIOUS INTERNAL DEBATE
**Issue**: `runningInConsole()` check breaks tenant functionality
**Filosofia**: DRY + KISS + SOLID + Multi-Tenant Zen

---

## 🔴 Il Problema Critico

Nel file `ResolveTenantConfigValueAction.php` esisteva questo blocco:

```php
if (app()->runningInConsole()) {
    $default = $_default;
    $res = config($key, $default);
    if (is_numeric($res) || \is_string($res) || \is_array($res) || $res === null) {
        /** @var float|int|string|array<mixed>|null $res */
        return $res;
    }

    throw new Exception('['.__LINE__.']['.class_basename(self::class).']');
}
```

**Conseguenza**: Quando l'app gira in console (artisan, queue workers, scheduler), SALTA il merge delle configurazioni tenant e ritorna solo la config globale.

---

## ⚔️ IL DIBATTITO FURIOSO

### 👹 VOCE DEL DUBBIO (Pro Console Check)

**Argomento 1: Performance in Console**
> "I comandi artisan devono essere VELOCI! Fare il merge delle config per ogni tenant è LENTO!
> Immagina `php artisan config:cache` che deve processare 1000 tenant!"

**Argomento 2: Console = Setup/Admin Tasks**
> "I comandi console sono per amministrazione, non per tenant! Migrazioni, cache clearing,
> seed sono operazioni GLOBALI! Perché mai un tenant dovrebbe influenzarle?"

**Argomento 3: Rischio Sicurezza**
> "Se un tenant può modificare config in console, potrebbe ROMPERE l'intera applicazione!
> Il console DEVE essere isolato dai tenant per sicurezza!"

**Argomento 4: Complexity**
> "Il sistema multi-tenant è già complesso. Aggiungere tenant-awareness in CONSOLE
> aumenta la complessità esponenzialmente. KISS dice di non farlo!"

**Conclusione Voce del Dubbio:**
```
✅ Keep console check
✅ Console = admin space, tenant-free
✅ Performance & Security first
❌ Rimuovere il check è pericoloso
```

---

### 🦸 VOCE DELLA RAGIONE (Anti Console Check)

**Contro-Argomento 1: Queue Workers SONO Console!**
> "I queue workers girano con `php artisan queue:work`. Se saltiamo i tenant config,
> i JOB IN CODA NON VEDONO LE CUSTOMIZZAZIONI TENANT! Questo è INACCETTABILE!
>
> Esempio REALE:
> - Tenant A ha email provider = AWS SES
> - Tenant B ha email provider = Mailgun
>
> Con il check console, TUTTI i job usano il provider GLOBALE invece di quello tenant!"

**Contro-Argomento 2: Scheduled Tasks**
> "Il Laravel Scheduler gira in console! Se un tenant ha customizzato gli orari dei backup,
> o ha task specifici configurati, vengono IGNORATI! Questo rompe completamente
> il paradigma multi-tenant!"

**Contro-Argomento 3: Artisan Commands Tenant-Specific**
> "Molti comandi artisan DEVONO essere tenant-aware:
> ```bash
> php artisan tenant:migrate --tenant=acme
> php artisan tenant:seed --tenant=acme
> php artisan tenant:backup --tenant=acme
> ```
>
> Come fai senza le loro config?!"

**Contro-Argomento 4: Il Check È UNA BOMBA SILENZIOSA**
> "Il problema peggiore: funziona in dev (browser), fallisce in prod (queue)!
> Debug NIGHTMARE perché il comportamento è diverso tra web e console!"

**Contro-Argomento 5: Laraxot Philosophy Violation**
> "La filosofia Laraxot dice: 'Unified behavior across contexts'.
> Un'app multi-tenant DEVE comportarsi da multi-tenant OVUNQUE,
> non solo nel browser!"

**Contro-Argomento 6: Non È Più Lento**
> "Il merge config è O(n) dove n = numero chiavi config. Con Opcache + Config cached,
> l'overhead è TRASCURABILE (<1ms). Performance non è una scusa valida!"

**Contro-Argomento 7: Security È OPPOSTA**
> "ISOLARE i tenant in console è MENO sicuro! Perché?
> - Job queue di Tenant A potrebbero leakare dati a Tenant B
> - Nessun tracking di quale tenant ha eseguito cosa
> - Logs confusi senza context tenant
>
> Tenant-awareness MIGLIORA la sicurezza, non la peggiora!"

**Conclusione Voce della Ragione:**
```
❌ Remove console check IMMEDIATELY
✅ Tenant config MUST work everywhere
✅ Queue workers, schedulers, commands need it
✅ Consistency > fake performance gains
✅ Security through tenant isolation, not bypass
```

---

## 🏆 IL VINCITORE: VOCE DELLA RAGIONE

### Perché Ha Vinto

1. **Queue Workers Requirement**: INCONFUTABILE. I worker DEVONO avere tenant config.
2. **Consistency Principle**: Un sistema multi-tenant che NON è multi-tenant in console è ROTTO.
3. **Real-World Impact**: Il check causava bugs REALI in produzione (l'utente l'ha dovuto commentare!).
4. **Performance Myth**: L'overhead è trascurabile con proper caching.
5. **Security Truth**: Tenant isolation migliora security, non la danneggia.

### La Filosofia Laraxot

> "Un'architettura multi-tenant deve essere consistente attraverso tutti i contesti di esecuzione.
> Web, console, queue, scheduler - tutti devono rispettare le configurazioni tenant.
> Altrimenti non è multi-tenant, è multi-personalità."

### KISS Applied Correctly

Il check `runningInConsole()` sembra KISS (semplice = skippa logic), ma è FALSA semplicità:
- Aggiunge COMPLESSITÀ nascosta (comportamento diverso web vs console)
- Crea BUGS silenziosi (dev works, prod fails)
- Viola SINGLE RESPONSIBILITY (config resolver non dovrebbe sapere del context)

**VERO KISS**:
```php
// Simple, consistent, always works
public function execute(string $key, ...): mixed
{
    // Get base config
    // Get tenant config
    // Merge them
    // Return merged
    // NO special cases, NO context checking
}
```

---

## ✅ Decisione Finale

### Remove Console Check Completely

**Reasoning:**
1. Multi-tenant means multi-tenant EVERYWHERE
2. Queue workers are console - they NEED tenant config
3. Consistency prevents bugs
4. Performance cost is negligible
5. Security improves with proper tenant isolation

### Additional Fix: Use `Arr::first()`

User suggestion è CORRETTA:

```php
// ❌ ATTUALE (verbose)
$segments = explode('.', $key);
$group = $segments[0] ?? null;

// ✅ MIGLIORE (DRY)
$group = Arr::first(explode('.', $key));
```

**Perché è migliore:**
- Più conciso (1 line vs 2)
- `Arr` già importato
- Semantic: "first element" è più chiaro di "[0] ?? null"
- Laravel idiomatic

---

## 🎯 Implementation Plan

### Step 1: Remove Console Check ✅
Already done by user (commented out).

### Step 2: Improve with `Arr::first()`
```php
// Line 23-24 current:
$segments = explode('.', $key);
$group = $segments[0] ?? null;

// New:
$group = Arr::first(explode('.', $key));
```

### Step 3: Update Validation
```php
// After Arr::first(), the check stays:
if (! is_string($group) || $group === '') {
    throw new Exception('['.__LINE__.']['.class_basename(self::class).']');
}
```

### Step 4: Add PHPDoc
```php
/**
 * Resolve tenant-specific configuration value.
 *
 * Merges base Laravel config with tenant-specific overrides.
 * Works consistently in web, console, queue, and scheduler contexts.
 *
 * @param string $key Config key (e.g., 'app.name', 'mail.driver')
 * @param string|int|array<mixed>|null $_default Default value if config not found
 * @return float|int|string|array<mixed>|null Resolved configuration value
 *
 * @throws Exception If config key is invalid or value type is unexpected
 */
```

### Step 5: Quality Checks
```bash
# PHPStan Level 10
./vendor/bin/phpstan analyse Modules/Tenant/app/Actions/Config/ --level=10

# Laravel Pint
./vendor/bin/pint Modules/Tenant/app/Actions/Config/ResolveTenantConfigValueAction.php

# PHP Syntax
php -l Modules/Tenant/app/Actions/Config/ResolveTenantConfigValueAction.php
```

---

## 📚 Lessons Learned

### Rule #1: Context-Agnostic Design
> Classes should NOT check execution context (console, web, test).
> This creates hidden complexity and inconsistent behavior.

### Rule #2: Multi-Tenant Everywhere
> If your architecture is multi-tenant, it's multi-tenant in ALL contexts.
> No exceptions, no special cases.

### Rule #3: Queue Workers Are Critical
> Never forget: queue workers run in console. They process tenant-specific jobs.
> Skipping tenant config breaks queues entirely.

### Rule #4: Performance Optimization Last
> Don't optimize prematurely. Measure first. Config merge is NOT a bottleneck.

### Rule #5: Consistency > Cleverness
> Simple, consistent code that works everywhere > clever optimizations that break edge cases.

---

## 🔗 References

- Multi-Tenant Architecture
- DRY + KISS Analysis
- [Laravel Queue Documentation](https://laravel.com/docs/queues)
- Tenant Core Functionality

---

**Debate Winner**: VOCE DELLA RAGIONE
**Decision**: Remove `runningInConsole()` check permanently
**Improvement**: Use `Arr::first()` for cleaner code
**Filosofia**: Consistency + Multi-Tenant Zen + DRY + KISS
**Status**: ✅ DOCUMENTED - Ready for Implementation


---

## Fonte: `docs/traits/README.md`

---
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
---

# Tenant

[![Module](https://img.shields.io/badge/Module-Tenant-8B0000.svg)]()
[![Laravel](https://img.shields.io/badge/Laravel-13-red?style=for-the-badge)](https://laravel.com/)](https://laravel.com/)
[![Filament](https://img.shields.io/badge/Filament-5-ffab00?style=for-the-badge)](https://filamentphp.com/)](https://filamentphp.com/)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge)](https://php.net/)](https://php.net/)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge)](https://php.net/)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue?style=for-the-badge)](https://www.php-fig.org/psr/psr-12/)](https://www.php-fig.org/psr/psr-12/)
[![Architecture](https://img.shields.io/badge/Architecture-Modular-purple?style=for-the-badge)](https://martinfowler.com/articles/paradigm-shifts.html)]()
]()

> **Core module for the FixCity Platform.**

## Perché esiste

Core module for the FixCity Platform.

## Superpoteri

- Modular component with XotBase patterns
- Professional-grade implementation
- Integrated with FixCity Platform

## Documentazione

| Lingua | Link |
|--------|------|
| 🇮🇹 Presentazione | Questo file (`README.md`) |
| 🇬🇧 Business card | [docs/readme-en.md](./docs/readme-en.md) |
| 📚 Wiki tecnica | [./docs/wiki/](./docs/) |

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
**Modulo** `Tenant` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5


---

## Fonte: `docs/wiki/README.md`

---
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
---

# LLM Wiki (module)

[![Module](https://img.shields.io/badge/Module-LLM Wiki (module)-8B0000.svg)]()
[![Laravel](https://img.shields.io/badge/Laravel-13-red?style=for-the-badge)](https://laravel.com/)](https://laravel.com/)
[![Filament](https://img.shields.io/badge/Filament-5-ffab00?style=for-the-badge)](https://filamentphp.com/)](https://filamentphp.com/)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge)](https://php.net/)](https://php.net/)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge)](https://php.net/)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue?style=for-the-badge)](https://www.php-fig.org/psr/psr-12/)](https://www.php-fig.org/psr/psr-12/)
[![Architecture](https://img.shields.io/badge/Architecture-Modular-purple?style=for-the-badge)](https://martinfowler.com/articles/paradigm-shifts.html)]()
]()

> **Core module for the FixCity Platform.**

## Perché esiste

Core module for the FixCity Platform.

## Superpoteri

- Modular component with XotBase patterns
- Professional-grade implementation
- Integrated with FixCity Platform

## Documentazione

| Lingua | Link |
|--------|------|
| 🇮🇹 Presentazione | Questo file (`README.md`) |
| 🇬🇧 Business card | [docs/readme-en.md](./docs/readme-en.md) |
| 📚 Wiki tecnica | [./docs/wiki/](./docs/) |

---

**Modulo** `Tenant` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5


---

## Fonte: `docs/wiki/_templates/concept.md`

---
qmd: "concept"
issues: []
discussions: []
title: "Untitled Concept"
type: concept
sources: ["raw/articles/source-filename.md"]
confidence: medium
created: "{{date}}"
updated: "{{date}}"
tags: [tag1, tag2]
related: []
---

# {{title}}

## Summary

_One-sentence description of this concept._

## Context

_Why this concept exists, what problem it addresses._

## Details

_Main content explaining the concept with examples and code snippets._

## Implementation

_How this concept is implemented in our codebase (with file references)._

## Benefits

- Benefit 1
- Benefit 2

## Related Concepts

- [[related-concept-1]]
- [[related-concept-2]]
- [docs/wiki/concepts/project-concept](../../wiki/concepts/project-concept.md)


---

## Fonte: `docs/wiki/_templates/entity.md`

---
qmd: "entity"
issues: []
discussions: []
title: "Entity Name"
type: entity
sources: ["raw/articles/source-filename.md"]
confidence: high
created: "{{date}}"
updated: "{{date}}"
tags: [person, organization, module]
related: []
---

# {{title}}

## Summary

_One-sentence description of this entity (person, organization, module, etc.)._

## Type

_Person | Organization | Module | Technology_

## Description

_Detailed description of the entity._

## Role in Project

_How this entity relates to the project, what role it plays._

## Key Contributions

- Contribution 1
- Contribution 2

## Related Pages

- [[concept-related-1]]
- [[decision-related-2]]


---

## Fonte: `docs/wiki/_templates/source.md`

---
qmd: "source"
issues: []
discussions: []
title: "Source Title"
type: source
sources: ["raw/articles/source-filename.md"]
confidence: high
created: "{{date}}"
updated: "{{date}}"
tags: [article, paper, documentation]
related: []
---

# {{title}}

## Source

- **URL**: _[original URL if applicable]_
- **Author**: _Author name_
- **Date**: _Publication date_
- **Type**: _Article | Paper | Documentation | Book Chapter_

## Summary

_2-3 sentence summary of what this source covers._

## Key Takeaways

1. **Takeaway 1**: Brief explanation
2. **Takeaway 2**: Brief explanation
3. **Takeaway 3**: Brief explanation

## Key Concepts Extracted

- [[concept-1]] - Concept created/updated from this source
- [[concept-2]] - Concept created/updated from this source

## Relevant Quotes

> "Important quote from source" (Section/Paragraph)

## Notes

_Any additional notes, context, or observations._

## Action Items

- [ ] Create concept page for: _concept name_
- [ ] Cross-reference with: _existing page_
- [ ] Verify claim: _specific claim that needs verification_


---

## Fonte: `docs/wiki/agents.md`

---
title: "Agenti: wiki Tenant"
type: reference
created: 2026-07-14
updated: 2026-12-16
---

# AGENTS.md — wiki Tenant

Fonte canonica: [istruzioni per le wiki di moduli e temi](../../../Xot/docs/wiki/AGENTS.md). Indice di questa wiki: [index.md](domain-01.md).


---

## Fonte: `docs/wiki/bmad-method.md`

---
issues: []
discussions: []
title: "BMAD Method v6.3 operativo nel progetto"
module: "Tenant"
type: concept
tags: [bmad, method]
created: 2026-07-14
updated: 2026-07-14
qmd: "bmad method"
related:
  - "./phpstan-corrections-january.md"
---
# BMAD Method v6.3 operativo nel progetto

## Regola pratica

BMAD non e' un generatore casuale di codice: e' il processo di delivery. Prima si sceglie il track, poi si produce il minimo artefatto utile, poi si implementa con story verificabili.

## Track da usare

- Quick Flow: bug fix, manutenzioni piccole, refactor localizzati, modifiche chiare gia' comprese.
- BMad Method: feature di prodotto, dashboard, workflow utente, cambiamenti con requisiti e architettura da allineare.
- Enterprise: compliance, multi-tenant, sicurezza, integrazioni critiche, impatti cross-progetto.

## Flusso obbligatorio quando il task non e' banale

1. Consultare LLM Wiki/QMD prima di toccare codice o documentazione.
2. Invocare `bmad-help` se lo stato del lavoro non e' evidente.
3. Usare chat/contesto fresco per ogni workflow BMAD sostanziale.
4. Per BMad Method: `bmad-create-prd` -> `bmad-create-architecture` -> `bmad-create-epics-and-stories` -> `bmad-check-implementation-readiness` -> `bmad-sprint-planning` -> `bmad-create-story` -> `bmad-dev-story` -> `bmad-code-review`.
5. Per Quick Flow: `bmad-quick-dev`, ma solo se scope e impatti sono realmente contenuti.
6. Aggiornare `docs/wiki` del modulo/tema coinvolto e reindicizzare con QMD.

## Regole Laraxot da mantenere

- Non creare nuovi moduli: riusare quelli esistenti.
- Git forward-only: leggere la storia e' consentito, tornare indietro con checkout/reset/revert no, salvo richiesta esplicita.
- Prima di operazioni GitHub o sincronizzazione git: `git remote -v`.
- Logica applicativa in Actions/Queueable Actions, non in Services.
- Quality gate proporzionati al cambio; per PHP almeno `php -l`, PHPStan mirato e `git diff --check`.

## LLM Wiki locale

- Raw ufficiale BMAD: `docs/raw/bmad/llms-full.txt`.
- Sintesi progetto: `docs/wiki/bmad-method-v63.md`.
- Ogni modulo/tema mantiene questa nota in `docs/wiki/bmad-method.md` come promemoria operativo.


---

## Fonte: `docs/wiki/bugfix/inadmin-helper-autoload.md`

---
title: "Bugfix: `inAdmin()` undefined during `package:discover`"
module: "Tenant"
type: concept
tags: [inadmin, helper, autoload]
created: 2026-07-14
updated: 2026-07-14
qmd: "inadmin helper autoload"
related:
  - "./phpstan-corrections-january.md"
---
# Bugfix: `inAdmin()` undefined during `package:discover`

## Symptom

During Composer scripts:

- `Generating optimized autoload files`
- `Illuminate\\Foundation\\ComposerScripts::postAutoloadDump`
- `@php artisan package:discover --ansi`

The process fails with:

- `Call to undefined function Modules\\Tenant\\Services\\inAdmin()`

## Root cause

`TenantService::config()` (and the morph-map resolver) relied on a global helper function `inAdmin()`.

In this codebase the authoritative implementation is `Modules\\Xot\\Services\\RouteService::inAdmin()`.
The `inAdmin()` helper is expected to be a thin wrapper around that service, but during `package:discover` it is **not guaranteed** that helper files are already loaded/available in the current execution context.

As a result, calling `inAdmin()` directly can break Composer automation.

## Fix

- Replace `getModuleModels()` helper function calls with direct use of `GetAllModelsByModuleNameAction` in critical bootstrap paths.
- This ensures actions are always available via service container, while helper functions might not be loaded during `package:discover`.

## Files changed

- `Modules/Tenant/app/Services/Config/Resolvers/MorphMapConfigResolver.php` - Replaced `getModuleModels()` with direct action call
- `Modules/Tenant/app/Actions/Models/GetTenantModelClassAction.php` - Replaced `getModuleModels()` with direct action call

## Solution Details

**Problem**: Helper functions (`getModuleModels()`) are loaded via `"files": ["helpers/Helper.php"]` in `composer.json`, but during `package:discover`, the autoload order is not guaranteed.

**Solution**: Use actions directly instead of helper functions in critical bootstrap paths:

```php
// ❌ BEFORE - Helper function (may not be loaded)
$models = getModuleModels($moduleName);

// ✅ AFTER - Direct action call (always available)
/** @var \Modules\Xot\Actions\Model\GetAllModelsByModuleNameAction $action */
$action = app(\Modules\Xot\Actions\Model\GetAllModelsByModuleNameAction::class);
$models = $action->execute($moduleName);
```

**Why this works**: Actions are registered in the service container and are always available, regardless of autoload order.

## Notes

This follows the existing architecture documented in `Modules/Xot/docs/helpers-architecture-analysis.md`:

- Helper functions are convenience wrappers
- Services contain the real logic

In critical bootstrap paths (Composer scripts, service providers, config resolution), prefer the service method instead of relying on helper autoload order.


---

## Fonte: `docs/wiki/commands/index.md`

---
qmd: "index"
issues: []
discussions: []
title: "Commands Index"
type: index
created: 2026-05-11
updated: 2026-05-11
tags: [commands, index, on-demand]
related:
  - ../rules/00-TRIGGER_MAP.md
  - ../rules/on-demand-pattern.md
---

# Commands Index

Le Commands progettuali vivono qui, nel wiki del Module **Tenant**, e vengono caricate **on-demand**.

> Vedi anche → [Trigger Map](../rules/00-TRIGGER_MAP.md)

## Regola

1. individua il trigger del task
2. consulta `../rules/00-TRIGGER_MAP.md`
3. se serve, esegui `qmd search "<topic>"`
4. leggi solo la Commands wiki pertinente

## Pattern di caricamento

| Pattern | Comando |
|---------|---------|
| Carica Commands specifica | `Read ../commands/<name>.md` |
| Ricerca semantica | `qmd search "<topic>"` |
| Via trigger map | Consulta `../rules/00-TRIGGER_MAP.md` |

## Note

- La sorgente di verita' per le Commands e' sempre il wiki locale
- Non embeddare Commands nei prompt di avvio
- Per Commands globali, consulta il [wiki root](../../docs/wiki/commands/index-2.md)

## Aggiungere una Nuova COMMANDS

1. Crea `../commands/<nome>.md` con contenuto completo
2. Aggiungi la voce in `../rules/00-TRIGGER_MAP.md`
3. Aggiorna questo indice se la Commands e' ricorrente
4. Committa: `docs: add commands <nome>`



---

## Fonte: `docs/wiki/concepts/context-overflow-prevention.md`

---
issues: []
discussions: []
title: "Context Overflow Prevention"
module: "Tenant"
type: concept
tags: [context, overflow, prevention]
created: 2026-07-14
updated: 2026-07-14
qmd: "context overflow prevention"
related:
  - "./phpstan-corrections-january.md"
---
## Context Overflow Prevention

context-mode MCP v1.0.121 comprime il 98% del contesto automaticamente.

- Canonical doc: `docs/wiki/concepts/context-overflow-prevention.md`
- Rule: `bashscripts/ai/rules/context-compression-discipline.md`
- Comandi: `ctx doctor`, `ctx stats`, `ctx purge`, `ctx upgrade`
- Install: `npm install -g context-mode@latest`
- AGENTS.md deve essere ≤50 righe stub (mai 200KB!)

*Riferimento: contesto >262K tokens causa API Error 400 durante compaction.*


---

## Fonte: `docs/wiki/concepts/duplicate-method-bodies.md`

---
issues: []
discussions: []
title: "corpi metodo duplicati — Tenant"
type: analysis
module: Tenant
tags: [dry, duplication, census, refactoring, tenant]
created: 2026-07-22
updated: 2026-07-22
qmd: "duplicate method bodies Tenant identical hash DRY"

related:
  - ../../../../../../docs/wiki/duplicate-method-bodies-census.md
  - ./method-name-homonyms.md
---

# Corpi metodo duplicati — Tenant

> **11** gruppi con corpo identico coinvolgono Tenant (su 790 totali progetto).
> Omonimo con corpo **diverso** = configurazione, e' nel [censimento omonimi](domain-01.md); qui solo corpi **identici**.

## Riepilogo (solo Tenant)

| Categoria | Gruppi | ~Righe duplicate |
|-----------|--------|------------------|
| `A_config_identical` | 2 | 40 |
| `B_business_duplicate` | 2 | 6 |
| `C_cross_name` | 1 | 12 |
| `M_database_layer` | 2 | 8 |
| `S_trivial_stub` | 4 | 19635 |

## Dettaglio

### B — Business logic con corpo identico (consolidare: 1 owner)

#### `getRows` — 2 classi · 3 righe · ~3 righe duplicate

- `Tenant` · `Domain::getRows` · `Modules/Tenant/app/Models/Domain.php:41`
- `Tenant` · `TenantDomain::getRows` · `Modules/Tenant/app/Models/TenantDomain.php:62`

#### `tenant` — 2 classi · 3 righe · ~3 righe duplicate

- `Tenant` · `TenantSetting::tenant` · `Modules/Tenant/app/Models/TenantSetting.php:48`
- `Tenant` · `TenantSubscription::tenant` · `Modules/Tenant/app/Models/TenantSubscription.php:70`

### C — Corpo identico, nomi diversi (copy-paste con rename)

#### `execute` / `onlyStringKeys` — 2 classi · 12 righe · ~12 righe duplicate

- `Tenant` · `FilterConfigStringKeysAction::execute` · `Modules/Tenant/app/Actions/Config/FilterConfigStringKeysAction.php:17`
- `Tenant` · `ConfigStringKeyFilter::onlyStringKeys` · `Modules/Tenant/app/Services/Config/ConfigStringKeyFilter.php:13`

### A — Hook framework con corpo identico (override ridondante / candidato default XotBase)

#### `getFormSchema` — 2 classi · 26 righe · ~26 righe duplicate

- `Tenant` · `DomainResource::getFormSchema` · `Modules/Tenant/app/Filament/Resources/DomainResource.php:21`
- `Tenant` · `DomainForm::getFormSchema` · `Modules/Tenant/app/Filament/Resources/DomainResource/Schemas/DomainForm.php:16`

#### `casts` — 2 classi · 14 righe · ~14 righe duplicate

- `Tenant` · `BaseModel::casts` · `Modules/Tenant/app/Models/BaseModel.php:21`
- `Xot` · `XotBaseModel::casts` · `Modules/Xot/app/Models/XotBaseModel.php:50`

### M — Layer database (migrations/factories/seeders)

#### `active` — 2 classi · 5 righe · ~5 righe duplicate

- `Tenant` · `DomainFactory::active` · `Modules/Tenant/database/Factories/DomainFactory.php:52`
- `Tenant` · `TenantFactory::active` · `Modules/Tenant/database/Factories/TenantFactory.php:47`
- `Tenant` · `DomainFactory::active` · `Modules/Tenant/database/factories/DomainFactory.php:52`
- `Tenant` · `TenantFactory::active` · `Modules/Tenant/database/factories/TenantFactory.php:51`

#### `run` — 2 classi · 3 righe · ~3 righe duplicate

- `Tenant` · `TenantSeeder::run` · `Modules/Tenant/database/Seeders/TenantSeeder.php:12`
- `Tenant` · `TenantSeeder::run` · `Modules/Tenant/database/seeders/TenantSeeder.php:12`
- `User` · `TenantSeeder::run` · `Modules/User/database/seeders/TenantSeeder.php:12`

### S — Stub banali (≤30 char) — rumore, non debito

4 gruppi — elenco omesso.


## Rigenerazione

```bash
python3 bashscripts/tools/census-duplicate-method-bodies.py
```


---

## Fonte: `docs/wiki/concepts/index.md`

---
qmd: "index"
issues: []
discussions: []
title: "concepts index — Tenant"
type: index
tags: [concepts, Tenant]
created: 2026-05-11
updated: 2026-07-27
---

# concepts Index — Tenant

Concetti specifici del modulo Tenant. Carica on-demand via `qmd search` o consulta il [trigger map root](/docs/wiki/rules/00-TRIGGER_MAP.md).

## Runtime tenant (2026-07-27)

- [tenant-module-status-registry](../../tenant-module-status-registry.md) — `modules_statuses.json` per overlay `config/local/{tenant}/`
- [module-filament-panel-triad.md](../../../../Modules/Xot/docs/wiki/concepts/module-filament-panel-triad.md) — trinità panel BO modulo
- [tenant-config-restoration-incident.md](./tenant-config-restoration-incident.md) — config tenant sacri
- Hub temi: [runtime-config-religion-hub](../../../../Themes/docs/shared-components/runtime-config-religion-hub.md)

## Struttura modulo

- [lowercase-tests-directory.md](domain-01.md) — solo `tests/`, mai `Tests/`
- [lowercase-database-factories-directory.md](domain-01.md) — solo `database/factories/`, mai `Factories_` / CamelCase
- [no-app-support-queueable-actions.md](domain-01.md) — conversione Services → Actions e contratto `execute()`
- [tenant-config-restoration-incident.md](./tenant-config-restoration-incident.md) — config tenant sacri

## Regola progetto

- [modules-structure-rules.md#database-folder-lowercase-rule](../../../../../../bashscripts/ai/wiki/concepts/modules-structure-rules.md#database-folder-lowercase-rule)


---

## Fonte: `docs/wiki/concepts/lowercase-database-factories-directory.md`

---
issues: []
discussions: []
title: Directory database lowercase — factories
type: concept
module: Tenant
tags: [tenant, database, factories, structure, laravel-modules]
created: 2026-07-01
updated: 2026-07-01
qmd: "tenant database factories lowercase no Factories_ CamelCase seeders migrations"
related:
  - ./lowercase-tests-directory.md
  - ../../../../../../bashscripts/ai/wiki/concepts/modules-structure-rules.md#database-folder-lowercase-rule
  - ../../../../../../bashscripts/ai/wiki/concepts/modules-structure-rules.md#module-structure-organization-rule
  - ../log.md
---

# Directory database lowercase — factories

Il modulo Tenant usa **solo** cartelle `database/` in minuscolo, allineate a Laravel e `composer.json` PSR-4.

## Regola

| Canonico | Vietato |
|----------|---------|
| `database/factories/` | `database/Factories/`, `database/Factories_/`, `database/Factories_old/` |
| `database/seeders/` | `database/Seeders/` |
| `database/migrations/` | `database/Migrations/` |

Regola progetto: [modules-structure-rules.md#database-folder-lowercase-rule](../../../../../../bashscripts/ai/wiki/concepts/modules-structure-rules.md#database-folder-lowercase-rule).

## Perché `Factories_/` non deve esistere

- Suffisso `_` o `_old` = copia stale, spesso in `.gitignore` ma ancora su disco → confusione su quale factory sia attiva.
- `composer.json` del modulo mappa `Modules\Tenant\Database\Factories\` → `database/factories/` (minuscolo).
- Duplicati CamelCase possono contenere import errati (es. `User\Models\Tenant` vs `Tenant\Models\Tenant`).

## Stato 2026-07-01

- **Canonico:** `database/factories/` (tutte le factory attive).
- **Rimosso:** `database/Factories_/` (copia stale, solo `DomainFactory` obsoleto + `.gitkeep`).
- **Rimosso:** `database/Factories/` (duplicato CamelCase già coperto in `factories/`).

Audit repo: `bash bashscripts/tools/audit-database-folder-lowercase.sh Tenant`

## Checklist agente

1. Nuova factory → solo `database/factories/{Model}Factory.php`.
2. Mai creare `Factories_`, `Factories_old`, `Seeders` maiuscolo.
3. File superato → `{Name}Factory.php.bak` **in-place** in `factories/`, non nuova cartella parallela.


---

## Fonte: `docs/wiki/concepts/lowercase-tests-directory.md`

---
issues: []
discussions: []
title: "Lowercase Tests Directory"
type: concept
module: Tenant
tags: [tenant, tests, pest, phpstan, structure]
created: 2026-06-30
updated: 2026-06-30
qmd: "tenant lowercase tests directory no Tests duplicate pest phpstan"
related:
  - ../../../../../Xot/docs/wiki/concepts/composer-root-skeleton-modular.md
---

# Lowercase Tests Directory

Il modulo Tenant deve usare solo `tests/` come cartella dei test.

## Regola

- `laravel/Modules/Tenant/tests/` e' la cartella canonica.
- `laravel/Modules/Tenant/Tests/` non deve esistere.
- I test devono restare Pest/PHP sotto la cartella minuscola.

## Motivo

`nwidart/laravel-modules` e Composer PSR-4 lavorano meglio con un solo path canonico per namespace/test. La doppia cartella `Tests`/`tests` crea ambiguita' su filesystem case-sensitive, aumenta il rumore PHPStan e puo' duplicare classi di test gia' presenti.

## Applicazione

Il contenuto di `Tests/` era gia' presente in `tests/`; la directory duplicata maiuscola e' stata rimossa.


---

## Fonte: `docs/wiki/concepts/method-name-homonyms.md`

---
tags: [documentation]
created: 2026-09-26
qmd: "method name homonyms"
issues: []
discussions: []
title: "censimento omonimi metodi — modulo Tenant"
type: analysis
module: Tenant
updated: 2026-06-15
related:
  - ../../../../../../docs/wiki/method-name-homonym-census.md
  - ../../../../../../bashscripts/docs/method-homonym-census.json
---

# Censimento omonimi metodi — Tenant

> **41** nomi metodo omonimi coinvolgono questo modulo (su 689 totali progetto).

## Riepilogo categoria (solo Tenant)

| Categoria | Metodi |
|-----------|--------|
| `A_filament_framework` | 17 |
| `E_scheda_stack` | 1 |
| `F_trait_name_collision` | 1 |
| `G_module_local` | 5 |
| `H_cross_module_homonym` | 17 |

## Dettaglio

### `A_filament_framework` (17 metodi)

Hook Filament/Laravel ripetuti — **non** debito. Elenco omesso.

### `E_scheda_stack`

#### `before` — 14 classi

- `Tenant` · `TenantBasePolicy` · `Modules/Tenant/app/Models/Policies/TenantBasePolicy.php`

### `F_trait_name_collision`

#### `getSushiRows` — 4 classi

- `Tenant` · `trait:SushiToCsv` · `Modules/Tenant/app/Models/Traits/SushiToCsv.php`
- `Tenant` · `trait:SushiToJson` · `Modules/Tenant/app/Models/Traits/SushiToJson.php`
- `Tenant` · `trait:SushiToJsons` · `Modules/Tenant/app/Models/Traits/SushiToJsons.php`
- `Tenant` · `trait:SushiToPhpArray` · `Modules/Tenant/app/Models/Traits/SushiToPhpArray.php`

### `G_module_local`

#### `canResolve` — 3 classi

- `Tenant` · `DatabaseConfigResolver` · `Modules/Tenant/app/Services/Config/Resolvers/DatabaseConfigResolver.php`
- `Tenant` · `MorphMapConfigResolver` · `Modules/Tenant/app/Services/Config/Resolvers/MorphMapConfigResolver.php`
- `Tenant` · `StandardConfigResolver` · `Modules/Tenant/app/Services/Config/Resolvers/StandardConfigResolver.php`

#### `getJsonFile` — 3 classi

- `Tenant` · `TestSushiModel` · `Modules/Tenant/app/Models/TestSushiModel.php`
- `Tenant` · `trait:SushiToJson` · `Modules/Tenant/app/Models/Traits/SushiToJson.php`
- `Tenant` · `trait:SushiToJsons` · `Modules/Tenant/app/Models/Traits/SushiToJsons.php`

#### `resolve` — 3 classi

- `Tenant` · `DatabaseConfigResolver` · `Modules/Tenant/app/Services/Config/Resolvers/DatabaseConfigResolver.php`
- `Tenant` · `MorphMapConfigResolver` · `Modules/Tenant/app/Services/Config/Resolvers/MorphMapConfigResolver.php`
- `Tenant` · `StandardConfigResolver` · `Modules/Tenant/app/Services/Config/Resolvers/StandardConfigResolver.php`

#### `getOriginalConfig` — 2 classi

- `Tenant` · `MorphMapConfigResolver` · `Modules/Tenant/app/Services/Config/Resolvers/MorphMapConfigResolver.php`
- `Tenant` · `StandardConfigResolver` · `Modules/Tenant/app/Services/Config/Resolvers/StandardConfigResolver.php`

#### `getTenantConfig` — 2 classi

- `Tenant` · `MorphMapConfigResolver` · `Modules/Tenant/app/Services/Config/Resolvers/MorphMapConfigResolver.php`
- `Tenant` · `StandardConfigResolver` · `Modules/Tenant/app/Services/Config/Resolvers/StandardConfigResolver.php`

### `H_cross_module_homonym`

#### `getRows` — 11 classi

- `Tenant` · `Domain` · `Modules/Tenant/app/Models/Domain.php`
- `Tenant` · `TenantDomain` · `Modules/Tenant/app/Models/TenantDomain.php`
- `Tenant` · `TestSushiModel` · `Modules/Tenant/app/Models/TestSushiModel.php`
- `Tenant` · `trait:SushiToJson` · `Modules/Tenant/app/Models/Traits/SushiToJson.php`

#### `active` — 6 classi

- `Tenant` · `DomainFactory` · `Modules/Tenant/database/factories/DomainFactory.php`
- `Tenant` · `TenantFactory` · `Modules/Tenant/database/factories/TenantFactory.php`
- `Tenant` · `TestSushiModelFactory` · `Modules/Tenant/database/factories/TestSushiModelFactory.php`

#### `inactive` — 4 classi

- `Tenant` · `TenantFactory` · `Modules/Tenant/database/factories/TenantFactory.php`
- `Tenant` · `TestSushiModelFactory` · `Modules/Tenant/database/factories/TestSushiModelFactory.php`

#### `trans` — 6 classi

- `Tenant` · `TenantService` · `Modules/Tenant/app/Services/TenantService.php`

#### `users` — 6 classi

- `Tenant` · `Tenant` · `Modules/Tenant/app/Models/Tenant.php`

#### `getConnectionName` — 5 classi

- `Tenant` · `trait:SushiToJsons` · `Modules/Tenant/app/Models/Traits/SushiToJsons.php`

#### `getConfig` — 4 classi

- `Tenant` · `TenantService` · `Modules/Tenant/app/Services/TenantService.php`

#### `isActive` — 4 classi

- `Tenant` · `Tenant` · `Modules/Tenant/app/Models/Tenant.php`

#### `panel` — 4 classi

- `Tenant` · `AdminPanelProvider` · `Modules/Tenant/app/Providers/Filament/AdminPanelProvider.php`

#### `pending` — 2 classi

- `Tenant` · `TestSushiModelFactory` · `Modules/Tenant/database/factories/TestSushiModelFactory.php`

#### `getName` — 3 classi

- `Tenant` · `TenantService` · `Modules/Tenant/app/Services/TenantService.php`

#### `tenant` — 3 classi

- `Tenant` · `TenantSetting` · `Modules/Tenant/app/Models/TenantSetting.php`
- `Tenant` · `TenantSubscription` · `Modules/Tenant/app/Models/TenantSubscription.php`

_… +5 metodi in questa categoria_




## Rigenerazione

```bash
python3 bashscripts/tools/census-method-homonyms.py
```


---

## Fonte: `docs/wiki/concepts/no-app-support-queueable-actions.md`

---
title: "no app/Support — Tenant QueueableAction"
type: concept
tags: [tenant, actions, queueable-action, support, config, migration]
created: 2026-07-12
updated: 2026-07-13
qmd: "Tenant module no Support ConfigStringKeyFilter morph map merge config TenantService migration"
issues:
  - "https://github.com/laraxot/platform/issues/372"
discussions:
  - "https://github.com/laraxot/platform/discussions/273"
related:
  - ../../../../../../bashscripts/ai/wiki/concepts/modules-structure-rules.md#no-app-support-monorepo-migration
  - config-merge-philosophy.md
---

# Tenant — `app/Services/` senza PHP attivo

| Legacy | Action |
|--------|--------|
| `ConfigStringKeyFilter::onlyStringKeys` | `Actions/Config/FilterConfigStringKeysAction` |
| `ConfigStringKeyFilter::mergeRecursive` | `Actions/Config/MergeRecursiveStringKeyConfigAction` |

## TenantService → Action dirette (2026-07)

`TenantService` (facade statica) **eliminata**. I caller usano `app(SomeAction::class)->execute(...)` — **non** `handle()`.

| Ex `TenantService::` | Action |
|----------------------|--------|
| `getName()` | `GetTenantNameAction` |
| `filePath($f)` | `GetTenantFilePathAction` |
| `config($k,$d)` | `GetTenantConfigValueAction` |
| `getConfigPath($k)` | `GetTenantConfigPathAction` |
| `getConfig($n)` | `GetTenantConfigArrayAction` |
| `saveConfig($n,$d)` | `SaveTenantConfigAction` |
| `getConfigNames()` | `GetTenantConfigNamesAction` |
| `modelClass($n)` | `GetTenantModelClassAction` |
| `model($n)` | `GetTenantModelInstanceAction` |
| `trans($k)` | `TranslateTenantKeyAction` |
| `allModules()` | `GetTenantModulesAction` |

Config tenant (`config/{tenant}/*.php`): `app(GetTenantFilePathAction::class)->execute('…')`.

Test: mockare l'Action rilevante (`app()->instance(GetTenantFilePathAction::class, $mock)`), non più `TenantService`.

## Composizione e confini

Le Actions non ricevono altre Actions nel costruttore: quando un use case ne compone un altro usa `app(AltraAction::class)->execute(...)`. Questo mantiene identica la risoluzione sync/queue, evita grafi di injection inutili e rende ogni chiamante rintracciabile con `rg`.

I vecchi resolver e `TenantService` restano soltanto come file `.bak` per studio forward-only; non sono autoloadabili. Il contratto resolver vivo, se necessario, appartiene a `app/Contracts`, mai a `app/Services`.

## Perché

Config tenant e morph map devono ignorare chiavi non-string (PHPStan + merge sicuro). Static helper in Support impediva mock e coda; le Action restano pure e componibili nel `TenantServiceProvider` e trait Sushi.

## Collegamenti

- [no-app-support-monorepo-migration](../../../../../../bashscripts/ai/wiki/concepts/modules-structure-rules.md#no-app-support-monorepo-migration)


---

## Fonte: `docs/wiki/concepts/organizzativa-money.md`

---
issues: []
discussions: []
title: "Organizzativa Money"
module: "Tenant"
type: concept
tags: [organizzativa, money]
created: 2026-07-14
updated: 2026-07-14
qmd: "organizzativa money"
related:
  - "./phpstan-corrections-january.md"
---
## Organizzativa Money

### URL
`/performance/admin/performance-fondos/{id}/organizzativa-money`

### Scopo
Pagina che esegue il calcolo e la ripartizione della quota organizzativa
("Organizzativa Money") per un fondo performance, anno 2024 (tipo 'dip').

### Pipeline di calcolo (getViewData)
1. UpdateAssenzeAction — aggiorna assenze del personale
2. UpdateQuotaTeoricaAction — calcola quota teorica
3. UpdateBudgetAssegnatoAction — calcola budget assegnato
4. UpdateQuotaEffettivaAction — calcola quota effettiva
5. UpdateRestiAction — calcola i resti
6. UpdateTotValutatoreIdAction — aggiorna totali per valutatore
7. UpdateRestiPondByValutatoreIdAction — resti ponderati per valutatore
8. UpdateImportoTotaleByValutatoreIdAction — importo totale per valutatore
9. CheckSumAction — verifica somme

### Route
Registrata in PerformanceFondoResource::getPages():
- Path: '/{record}/organizzativa-money'
- Page: OrganizzativaMoney (XotBasePage)
- View: 'performance::performance_fondo.pages.organizzativa_money'

### Trigger
Action `OrganizzativaSpreadMoneyAction` nella tabella PerformanceFondo,
collegamento via `PerformanceFondoResource::getUrl('organizzativa-money', ...)`.

### Files chiave
- Pages: Modules/Performance/app/Filament/Resources/PerformanceFondoResource/Pages/OrganizzativaMoney.php
- Action: Modules/Performance/app/Filament/Actions/Table/OrganizzativaSpreadMoneyAction.php
- Resource: Modules/Performance/app/Filament/Resources/PerformanceFondoResource.php



---

## Fonte: `docs/wiki/concepts/ponytail-audit.md`

---
created: 2026-09-26
qmd: "ponytail audit"
issues: []
discussions: []
title: "Ponytail audit Tenant"
type: concept
module: Tenant
tags: [ponytail, audit, tenant]
updated: "2026-07-01"
related:
  - "./tenant-config-restoration-incident.md"
  - "../../ponytail-audit-over-engineering.md"
---

# Ponytail audit — Tenant

> Delta modulo Tenant: findings locali, rimandi agli hub progetto e incidenti collegati.

**Incidente 2026-07-01:** config tenant per dominio eliminate per errore in cleanup repo-wide — fuori perimetro ponytail. Vedi [tenant-config-restoration-incident.md](./tenant-config-restoration-incident.md).

- [Findings Tenant](../../ponytail-audit-over-engineering.md)
- [Hub audit](../../../../../../docs/audit/ponytail-audit.md)
- [Remediation](../../../../../../docs/project/ponytail-audit-remediation.md)

Aggiornare solo finding e stato specifici di questo modulo.


---

## Fonte: `docs/wiki/concepts/testing.md`

---
title: "Testing in Tenant"
type: concept
tags: [tenant, testing, pest, phpstan, sushi]
created: 2026-06-05
updated: 2026-12-23
qmd: "Tenant testing Pest TestCase SQLite UUID connessioni alias Sushi JSON PHPStan mockService"
issues:
  - "https://github.com/laraxot/base_predict_fila5/issues/255"
  - "https://github.com/laraxot/platform/issues/52"
discussions:
  - "https://github.com/laraxot/base_predict_fila5/discussions/222"
related:
  - ../../../tests/TestCase.php
  - ../../../tests/Unit/Models/TenantTest.php
  - ../../../../Predict/docs/stories/phpstan-modules-remediation.story.md
---

# Testing in Tenant

## Pest PHP

`uses(\Modules\Tenant\Tests\TestCase::class)`.

## TestCase

- Il [TestCase](../../../tests/TestCase.php) usa `CreatesApplication` di Xot e `DatabaseTransactions` sulla connessione predefinita. Il rollback copre anche gli alias della medesima connessione. Una connessione distinta richiede isolamento separato.
- Helper: `tenantModel()`, `secondTenantModel()`, `sushiModel()`, `sushiJsonPath()`, `setCurrentTenant()`
- `mockService()` delega a `mockAppService()`. Per lo stato dei test Sushi usare le proprietà tipizzate `$model` e `$baseModel` del TestCase locale.

## Verifica indipendente in Predict

Le tre esecuzioni Pest hanno coperto **22 test distinti su 22 selezionati**, 98 asserzioni e nessun test saltato. Il processo di ogni esecuzione usava Bubblewrap con rete isolata, progetto in sola lettura, file di ambiente e directory scrivibili temporanei, SQLite usa e getta e connessioni Orbit in memoria.

| Prove | Test superati | Asserzioni |
|---|---:|---:|
| [Alias](../../../tests/Feature/ModuleConnectionAliasTest.php), [Sushi JSON](../../../tests/Integration/Traits/SushiToJsonIntegrationTest.php), [percorsi](../../../tests/Unit/Actions/Config/GetTenantFilePathActionTest.php) e [ID numerici in stringa](../../../tests/Unit/Actions/CreateJsonFileByRecordActionStringIdTest.php) | 14 | 68 |
| [Sushi CSV e array PHP](../../../tests/Unit/TenantStatementCoverageTest.php), filtri `csv trait` e `SushiToPhpArray` | 2 | 16 |
| [TenantTest](../../../tests/Unit/Models/TenantTest.php), compresi factory e cast delle impostazioni | 6 | 14 |

### Preparazione del modello

Su SQLite vuoto, la prima creazione fallisce con `no such table: tenants`. Il controllo della disponibilità del database esegue `SELECT 1` e quindi da solo non garantisce la presenza della tabella. Per ripetere la prova creare nel **solo database SQLite temporaneo** la tabella seguente prima di avviare Pest.

```sql
CREATE TABLE tenants (
    id TEXT PRIMARY KEY NOT NULL CHECK (length(id) = 36),
    name TEXT NOT NULL,
    slug TEXT UNIQUE,
    domain TEXT,
    "database" TEXT,
    is_active INTEGER,
    settings TEXT,
    updated_at TEXT,
    created_at TEXT
);
```

Dalla cartella `laravel/` eseguire `./vendor/bin/pest Modules/Tenant/tests/Unit/Models/TenantTest.php` nell'ambiente isolato. Il vincolo verifica la lunghezza dell'identificativo generato da [Tenant](../../../app/Models/Tenant.php). È una fixture ridotta, priva di dati reali. Nessuna migrazione è stata eseguita.

### Limiti e prossima verifica

Il [modello base di Tenant](../../../app/Models/BaseModel.php) usa `tenant`. Il [provider](../../../app/Providers/TenantServiceProvider.php) può risolverla sulla connessione predefinita. Il [modello base di User](../../../../User/app/Models/BaseModel.php) usa `user`. Sono presenti tre file `create_tenants_table.php` nelle [migrazioni User](../../../../User/database/migrations/). Prima del rilascio verificare su due database temporanei distinti quale connessione possiede la tabella e se le scritture vengono annullate su ciascuna. Le prove Sushi usano tenant in memoria e un file di test condiviso. Restano aperti l’isolamento tra database diversi e l’accesso tramite pannello Filament.

## PHPStan (2026-06-13)

- `SushiToJsonTraitIntegrationTest`: usare `secondTenantModel()->id` invece di `$this->secondTenant->id`
- Il TestCase locale espone i modelli tipizzati usati dalle suite Pest.

## Quality gate

```bash
cd laravel
./vendor/bin/pest Modules/Tenant/tests
./vendor/bin/phpstan analyse Modules/Tenant
```

## Completamento

- [ ] Test integrazione multi-tenant con Filament panel bound
- [ ] Verificare su tenant distinti la copia isolata di configurazione di [GetTenantFilePathAction](../../../app/Actions/Config/GetTenantFilePathAction.php) per i file JSON Sushi.


---

## Fonte: `docs/wiki/concepts/visual-testing-playwright-puppeteer.md`

---
status: active
qmd: "visual testing playwright puppeteer"
issues: []
discussions: []
title: Visual Testing con Playwright e Puppeteer — Modulo Tenant
type: concept
sources:
  - https://playwright.dev/docs/test-snapshots
  - https://playwright-php.dev/
  - https://www.browserstack.com/guide/playwright-vs-puppeteer
confidence: high
created: 2026-05-04
updated: 2026-05-04
tags: [visual-testing, playwright, puppeteer, e2e, screenshot, laravel, Tenant]
related:
  - playwright-testing-policy
---

# Visual Testing con Playwright e Puppeteer — Modulo Tenant

## Panoramica

Il testing visivo (visual regression testing) permette di rilevare cambiamenti UI non intenzionali confrontando screenshot di riferimento con screenshot attuali.

Per la policy di collocazione dei test: vedi [Playwright Testing Policy](../../../../../../bashscripts/ai/wiki/concepts/visual-browser-tooling.md#playwright-testing-policy).

## Collocazione Test

I test Playwright del modulo Tenant appartengono a:

```
laravel/Modules/Tenant/tests/Playwright/
```

## Playwright vs Puppeteer

| Criterio | Playwright | Puppeteer |
|----------|-----------|-----------|
| **Browser** | Chromium, Firefox, WebKit | Chrome/Chromium |
| **Auto-wait** | Integrato | Manuale |
| **Laravel** | Pest v4 nativo | Node.js |
| **Uso consigliato** | Standard progetto | Task Chrome-only |

## Esempio Base

```javascript
// laravel/Modules/Tenant/tests/Playwright/visual-regression.spec.js
import { test, expect } from '@playwright/test';

test('Tenant UI renders correctly', async ({ page }) => {
    await page.goto('/it/...');
    await page.waitForLoadState('networkidle');
    await expect(page).toHaveScreenshot('Tenant-initial.png', {
        maxDiffPixelRatio: 0.02,
        animations: 'disabled'
    });
});
```

## Best Practices

1. **Atomici**: Screenshot di singoli componenti, non pagine intere
2. **Stabile**: Usa `maxDiffPixelRatio: 0.02` per tolleranza sub-pixel
3. **Mascherare dinamici**: Usa `mask` per timestamp, avatar, dati variabili
4. **Animazioni**: Disabilita con `animations: 'disabled'`
5. **CI/CD**: Esegui in ambiente Docker consistente

## Risorse

- [Playwright Docs](https://playwright.dev/)
- [Visual Control Mastery](../../../../../../bashscripts/ai/wiki/concepts/visual-browser-tooling.md#visual-control-mastery)
- [Playwright Testing Policy](../../../../../../bashscripts/ai/wiki/concepts/visual-browser-tooling.md#playwright-testing-policy)


---

## Fonte: `docs/wiki/configurationdistribution.md`

---
title: "Configurationdistribution"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "Configurationdistribution"
issues: []
discussions: []
module: Tenant
concept: Configuration Distribution
last_updated: 2026-04-15
---

# Configuration Distribution

PTVX allows each tenant to have its own configuration overrides without modifying the core application code. This is achieved through a **Hierarchical Merging System**.

## 1. Directory Structure

Tenant-specific configurations are stored in subdirectories named after the tenant slug:

```text
config/
├── app.php                # Base configuration (Global)
├── tenant_acme/
│   ├── app.php            # ACME Corp overrides
│   └── database.php       # ACME specific DB settings
└── tenant_widgets/
    └── app.php            # Widgets Inc overrides
```

## 2. Merging Logic

The `TenantService::config()` method handles the merging:
1. **Load Global**: Retrieves the base configuration from the standard `config/` directory.
2. **Load Tenant**: Checks for a corresponding file in the tenant's configuration subdirectory.
3. **Merge**: Overwrites global keys with tenant-specific values.
4. **Cache**: Stores the result in the Laravel `Config` repository for the current request.

## 3. Usage Pattern

Developers should use the `TenantService` to access tenant-aware configuration:

```php
// ✅ CORRECT - Explicitly tenant-aware
$appName = TenantService::config('app.name');

// ❌ WRONG - This will only return global config
$appName = config('app.name');
```

## 4. Security: Sandboxing
Tenant-specific configurations are isolated at the file system level. The `TenantService` ensures that one tenant cannot access another tenant's configuration subdirectory.

---
**Related Pages:**
- [[Tenant Module Architecture]]
- [[Tenant Identification]]
- [[Database Isolation]]


---

## Fonte: `docs/wiki/how-to/gitmodules-sync-session.md`

---
title: "Gitmodules sync session — note modulo/tema"
type: how-to
tags: [git, gitmodules, sync, quality-gates, merge-conflict]
created: 2026-07-21
updated: 2026-07-21
qmd: "gitmodules sync session module theme note story-003"
issues:
  - "https://github.com/provtv/base_ptv_fila5/issues/201"
discussions: []
related:
  - "../../../../../../docs/stories/STORY-003-gitmodules-sync-conflict-sweep.md"
  - "../../../../../../bashscripts/ai/wiki/memories/git-sync-fleet-remotes.md#gitmodules-sync"
---

# Gitmodules sync session

Sessione orchestrata dal prompt `bashscripts/tools/prompts/02-gitmodules-sync.md` (v5.1) e da **STORY-003**.

## Cosa fare su questo owner

1. `git remote -v` — sync **tutte** le organizzazioni (`fetch` + `pull --ff-only` + `push`, mai `--force`).
2. Quality gates da `laravel/`: phpstan → phpmd → phpinsights (`--composer=composer.lock`).
3. Marker Git: risoluzione manuale forward-only (no `git restore`).

## Canon

- Story: [../../../../../../docs/stories/STORY-003-gitmodules-sync-conflict-sweep.md](../../../../../../docs/stories/STORY-003-gitmodules-sync-conflict-sweep.md)
- Report: [../../../../../../bashscripts/ai/wiki/memories/git-sync-fleet-remotes.md#gitmodules-sync](../../../../../../bashscripts/ai/wiki/memories/git-sync-fleet-remotes.md#gitmodules-sync)
- Issue base: https://github.com/provtv/base_ptv_fila5/issues/201


---

## Fonte: `docs/wiki/index.md`

---
issues: []
discussions: []
title: "Tenant Module LLM Wiki"
module: "Tenant"
type: concept
tags: [index]
created: 2026-07-14
updated: 2026-07-27
qmd: "index"
related:
  - "./phpstan-corrections-january.md"
---
# Tenant Module LLM Wiki

Indice operativo del wiki Tenant.

## Struttura canonica (sacred)

- [concepts/](./concepts/): Pattern architetturali e metodologie multi-tenant.
- [entities/](./entities/): Modelli e componenti chiave.
- [sources/](./sources/): Dati di ricerca e link esterni.
- [comparisons/](./comparisons/): Implementazioni alternative.
- [decisions/](./decisions/): ADL (Architectural Decision Log).
- [troubleshooting/](./troubleshooting/): Problemi noti e soluzioni.
- Storico modulo fuori dal wiki canonico: [../legacy/](../legacy/) (se presente).
- [_templates/](./_templates/): Template standard.

## Regole collegate

- [forbidden-folders-rule](../../../../../bashscripts/ai/wiki/concepts/modules-structure-rules.md#forbidden-folders): Vincoli strutturali strict.
- [llm-wiki-standard](../../../../docs/project/karpathy-llm-wiki-adoption.md): Mapping repository e ciclo di vita conoscenza.
- [laravel-multi-tenancy](../../../../docs/wiki/concepts/laravel-multi-tenancy.md): Multi-tenancy patterns.
- [lowercase-tests-directory](domain-01.md): solo `tests/`, mai `Tests/`.
- [lowercase-database-factories-directory](domain-01.md): solo `database/factories|seeders|migrations` minuscolo; mai `Factories_/`.
- [services-to-queueable-actions](domain-01.md): mapping completo `TenantService` → `app(...)->execute()` e regola no injection tra Actions.
- [tenant-module-status-registry](../tenant-module-status-registry.md) — registry `modules_statuses.json` per overlay tenant (`config/local/workorder/`)
- [runtime-config-religion-hub](../../../../Themes/docs/shared-components/runtime-config-religion-hub.md) — hub cross-modulo (permission, config.php, statuses)

## Scopo Tenant Module

Gestione multi-tenancy, isolamento dati, tenant scoping e provisioning.

## Compiled Pages

| Pagina | Tipo | Argomento | Data |
|--------|------|-----------|------|
| [.gitkeep](./concepts/.gitkeep) | Concept | - | 2026-04-21 |
| [tenant-module-status-registry](../tenant-module-status-registry.md) | Concept | Registry moduli abilitati per tenant | 2026-07-27 |
| [tenant-config-restoration-incident](./concepts/tenant-config-restoration-incident.md) | Troubleshooting | Ripristino config tenant 2026-07-01 | 2026-07-01 |
| [lowercase-database-factories-directory](domain-01.md) | Concept | `database/factories/` canonico; `Factories_` vietata | 2026-07-01 |
| [lowercase-tests-directory](domain-01.md) | Concept | Cartella test canonica minuscola | 2026-06-30 |
| [xotbase-table-columns-enforcement](domain-01.md#xotbase-table-columns-enforcement-4342b35c33) | Concept | 1 Table file — DomainsTable populated | 2026-05-07 |

## Best Practices

- Usare Actions per tenant logic (vedi [actions-over-services-governance](https://github.com/laraxot/platform/blob/main/.opencode/skills/actions-over-services-governance/SKILL.md))
- Implementare `casts()` method non `$casts` property (vedi [model-casts-phpstan](../../../../docs/wiki/concepts/model-casts-phpstan.md))
- Usare tenant scoping (vedi [laravel-multi-tenancy](../../../../docs/wiki/concepts/laravel-multi-tenancy.md))

## Bad Practices

- NON creare Service classes - usare Actions (vedi [actions-over-services-governance](https://github.com/laraxot/platform/blob/main/.opencode/skills/actions-over-services-governance/SKILL.md))
- NON usare `dehydrated(false)` nei trait - blocca salvataggio (vedi Geo CoordinatePicker fix)
- NON confondere `modules_statuses.json` root con overlay tenant — per workorder vale `config/local/workorder/modules_statuses.json` (vedi [tenant-module-status-registry](../tenant-module-status-registry.md))

## False Friends

- `dehydrated(false)` sembra mantenere il campo nei dati ma blocca il salvataggio (vedi [coordinate-picker-filament5-save-pattern](../../Geo/docs/wiki/concepts/coordinate-picker-filament5-save-pattern.md))
- `live()` in Filament non rende il campo sempre live - serve `$applyStateBindingModifiers()` (vedi [coordinate-picker-state-binding-rule](../../Geo/docs/wiki/concepts/coordinate-picker-state-binding-rule.md))

## Troubleshooting

| Pagina | Tipo | Argomento |
|--------|------|-----------|
| [.gitkeep](./concepts/.gitkeep) | Concept | Template iniziale |

Aggiornato: 2026-07-27

## Shared Second Brain Discipline

- [second-brain-local-discipline](domain-01.md#second-brain-local-discipline-3dfc91984d) — local docs/wiki operating contract aligned with root LLM Wiki discipline.


---

## Fonte: `docs/wiki/iter7-migration-tenant.md`

# Migrazione iTER7 → Tenant

Migrato da dade1987/gestionale_commesse (iTER7) con permesso dell'autore, adattato ai confini Laraxot.

## Fusioni

- `Modules/Tenancy` (iTER7) → **Tenant**: là tenancy Filament
  per-pannello, attiva solo su studio, trait `BelongsToTenant` e
  scope fuori pannello. Qui: isolamento per ditta dall'inizio —
  `TenantContext` (ditta corrente), trait
  `app/Models/Traits/BelongsToTenant.php` (filtra e riempie
  `tenant_id` con contesto impostato, `scopeAcrossTenants()` come
  eccezione controllata). In questo progetto lo usa solo
  `tests/Fixtures/Traits/BelongsToTenantProbe`, con il test
  `BelongsToTenantTest`; i modelli di dominio lo applicano nei
  progetti che ne hanno. Non si cancella perché «non usato» qui.
- `Modules/Platform` (iTER7) → **Tenant**: feature visibility per
  account (`AccountFeatures`, `PlatformSetting`) diventa
  `TenantFeatureEnum` + `TenantFeatureSetting` + azioni
  accendi/controlla, default in `config/tenant-features.php`.
  Configurazione per ditta, **niente pannelli per settore**: i
  mestieri sono pacchetti dati, non superfici separate.
- Anagrafica tenant/domini/impostazioni/sottoscrizioni era già in
  questa repo: non duplicata.

## Confini

- Identità, login, ruoli: modulo User. Tenant dice per quale ditta
  si lavora e quali funzioni sono accese.
- Ogni modulo di dominio applica `BelongsToTenant` ai propri modelli.

## Residui

- Middleware/job che imposta `TenantContext` da dominio/sessione
  nella base ospite; applicazione del trait ai modelli di dominio
  negli altri moduli (uno per swarm).
- Schermata Filament funzioni ditta nel pannello esistente.

Enum Laraxot (correzione 2026-12-23): `TenantFeatureEnum` implementa
`HasColor, HasIcon, HasLabel` con `Modules\Xot\Traits\EnumTrait`;
label/color/icon/description da traduzioni `values.<valore>.*` nei file
lang `*_enum.php` (it/en, de), niente hardcoded.


---

## Fonte: `docs/wiki/log.md`

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "log"
issues: []
discussions: []
title: "Activity Log"
module: "Tenant"
---

# Activity Log — Tenant

> **Purpose:** Append-only chronological activity record tracking ingests, queries, and lint passes.

## Log Entries

## [2026-07-27] [GRAVE] Remote GitHub — collisione entrambe false

- `code-quality-improvement-report.md`: HEAD=`base_project` vs other=`base_workorder` — **entrambi sbagliati**
- Correzione: `cd laravel/Modules/Tenant && git remote -v` → `laraxot/module_tenant_fila5`
- Memory: [github-remote-collision-wrong-base.md](domain-01.md)
- Canon: [module-github-remote-discipline](../../../../../bashscripts/ai/wiki/memories/git-sync-fleet-remotes.md#module-github-remote-discipline) · skill [module-theme-git-remote-resolve](../../../../../docs/wiki/skills/module.md#module-theme-git-remote-resolve)

## [2026-07-01] [INGEST] Database factories — rimossa `Factories_/`

- Regola generica: [modules-structure-rules.md#database-folder-lowercase-rule](../../../../../bashscripts/ai/wiki/concepts/modules-structure-rules.md#database-folder-lowercase-rule)
- Wiki modulo: [lowercase-database-factories-directory.md](domain-01.md)
- `database/Factories_/` era copia stale (gitignore); canonico = `database/factories/`
- Aggiornati: `method-name-homonyms.md` (path solo minuscolo), `concepts/index.md`, `index.md`
- Audit: `bash bashscripts/tools/audit-database-folder-lowercase.sh Tenant`

## [2026-06-30] [LINT] Removed duplicate uppercase Tests directory

- Regola: il modulo Tenant usa solo `tests/`.
- `Tests/` era duplicata rispetto a `tests/` e non deve esistere.
- Wiki: `docs/wiki/concepts/lowercase-tests-directory.md`.

### Format

```
[YYYY-MM-DD HH:MM:SS UTC] [OPERATION] Description
```

**Operations:**
- `INGEST` — Added raw document to wiki
- `QUERY` — Answered question from wiki
- `LINT` — Maintained wiki quality
- `UPDATE` — Modified existing wiki page

---

**Last Activity:** 2026-07-01  
**Total Operations:** 2


---

## Fonte: `docs/wiki/memories/github-remote-collision-wrong-base.md`

---
status: active
issues: []
discussions: []
title: collisione GitHub remote sbagliato nei docs Tenant
type: memory
tags: [github, git, merge, remote, tenant, grave]
module: Tenant
created: 2026-07-27
updated: 2026-07-27
qmd: "Tenant git remote module_tenant_fila5 base_project base_workorder collision grave"
related:
  - ../../../../../../bashscripts/ai/wiki/memories/git-sync-fleet-remotes.md#module-github-remote-discipline
  - ../../../../../../docs/wiki/rules/multi-repo-modules-themes-map.md
  - ../../../../../../bashscripts/ai/wiki/how-to/git-github.md#module-theme-github-issues
  - ../../code-quality-improvement-report.md
---

# Collisione Git: entrambe le parti sbagliate (Tenant)

## Errore

In `docs/code-quality-improvement-report.md` un conflitto Git aveva:

- HEAD → `laraxot/<nome repository>`
- other → `laraxot/<nome repository>`

**Entrambi errati.** Il remote del modulo è:

```bash
cd laravel/Modules/Tenant && git remote -v
# laraxot → git@github.com:laraxot/module_tenant_fila5.git
```

## Perché è grave

1. Scegliere «current» o «incoming» **non basta**: può essere falso vs falso.
2. Issue/discussion del mono finiscono nei docs del modulo → audit trail spezzato.
3. Altri agenti e `gh` operano sulla repo sbagliata.

## Regola operativa

Prima di scrivere URL GitHub in `Modules/*/docs` o `Themes/*/docs`:

1. `cd` nella cartella del componente
2. `git remote -v`
3. Usare quel owner/repo (o solo `#N` + istruzione remote)

Mai indovinare da nomi `base_*` del monorepo o di altri progetti.

## Canon cross-cutting

- [module-github-remote-discipline](../../../../../../bashscripts/ai/wiki/memories/git-sync-fleet-remotes.md#module-github-remote-discipline)
- [multi-repo-modules-themes-map](../../../../../../docs/wiki/rules/multi-repo-modules-themes-map.md)
- skill [module-theme-git-remote-resolve](../../../../../../docs/wiki/skills/module.md#module-theme-git-remote-resolve)


---

## Fonte: `docs/wiki/memories/gitignore-tests-claude-audit.md`

---
title: "gitignore Tests vs tests — claude-audit"
type: memory
module: Tenant
tags: [tenant, gitignore, claude-audit, pest]
created: 2026-07-09
updated: 2026-07-09
qmd: "gitignore Tests slash ignora tests Pest claude-audit zero test files"
issues:
  - "https://github.com/laraxot/module_tenant_fila5/issues/1"
discussions:
  - "https://github.com/laraxot/platform/discussions/304"
related:
  - ../../Xot/docs/wiki/concepts/claude-audit-static-all-modules.md
---

# `Tests/` in .gitignore e claude-audit

## Problema

Riga `Tests/` nel `.gitignore` del modulo: su WSL la libreria `ignore` è **case-insensitive** → esclude anche `tests/` (Pest) e `audit-coverage/tests/`.

claude-audit legge `.gitignore` → **0 test file** → finding «No Tests Found» (79/100).

## Fix

```gitignore
/Tests/
!tests/
!tests/**
!audit-coverage/
!audit-coverage/**
```

Usare `/Tests/` (solo legacy maiuscolo) + negazioni esplicite per Pest.

## Verifica

```bash
cd laravel/Modules/Tenant && node -e "
const ig=require('ignore');const fs=require('fs');
ig.add(fs.readFileSync('.gitignore','utf-8'));
console.log(ig.ignores('tests/Pest.php')); // false
"
```


---

## Fonte: `docs/wiki/memories/index.md`

---
qmd: "Index"
issues: []
discussions: []
title: "Index"
type: index
created: 2026-05-11
updated: 2026-07-27
tags: [memories, index, on-demand, github, remote]
related:
  - ../rules/00-TRIGGER_MAP.md
  - ../rules/on-demand-pattern.md
---

# Memories Index

Le Memories progettuali vivono qui, nel wiki del Module **Tenant**, e vengono caricate **on-demand**.

> Vedi anche → [Trigger Map](../rules/00-TRIGGER_MAP.md)

## Regola

1. individua il trigger del task
2. consulta `../rules/00-TRIGGER_MAP.md`
3. se serve, esegui `qmd search "<topic>"`
4. leggi solo la Memories wiki pertinente

## Pattern di caricamento

| Pattern | Comando |
|---------|---------|
| Carica Memories specifica | `Read ../memories/<name>.md` |
| Ricerca semantica | `qmd search "<topic>"` |
| Via trigger map | Consulta `../rules/00-TRIGGER_MAP.md` |

## Note

- La sorgente di verita' per le Memories e' sempre il wiki locale
- Non embeddare Memories nei prompt di avvio
- Per Memories globali, consulta il [wiki root](../../docs/wiki/memories/index.md)

## Memories locali (ricorrenti)

| Trigger | File |
|---------|------|
| Link GitHub / merge su `base_*` / `git remote -v` | [github-remote-collision-wrong-base.md](domain-01.md) |

## Aggiungere una Nuova MEMORIES

1. Crea `../memories/<nome>.md` con contenuto completo
2. Aggiungi la voce in `../rules/00-TRIGGER_MAP.md`
3. Aggiorna questo indice se la Memories e' ricorrente
4. Committa: `docs: add memories <nome>`



---

## Fonte: `docs/wiki/overview.md`

---
tags: [documentation]
qmd: "overview"
issues: []
discussions: []
title: "Wiki Overview"
module: "Tenant"
type: overview
created: "2026-04-15T08:28:50Z"
updated: "2026-04-15T08:28:50Z"
---

# Tenant Wiki Overview

> **Based on:** Andrej Karpathy's LLM Knowledge Base pattern  
> **Created:** 2026-04-15T08:28:50Z

## What This Wiki Is

This is a **self-maintaining knowledge base** for the Tenant module. AI agents ingest raw documents, synthesize wiki pages, and keep everything organized.

## How to Use

### For Humans

1. **Drop raw documents** in `raw/articles/`, `raw/code-examples/`, etc.
2. **Tell AI:** "Ingest docs/raw/articles/{filename}"
3. **Ask questions:** "Based on the wiki, how does {feature} work?"
4. **Search:** `qmd search "your question"` (in docs/ folder)

### For AI Agents

1. **Read** `wiki/index.md` for overview
2. **Ingest** raw documents → create wiki pages with YAML frontmatter
3. **Update** `wiki/index.md` and `wiki/log.md` after each operation
4. **Link** related pages in frontmatter `related:` field
5. **Commit** after each ingest/query/lint

## Structure

```
docs/
├── wiki/           # LLM-generated knowledge
│   ├── index.md    # Content catalog
│   ├── log.md      # Activity log
│   ├── overview.md # This file
│   ├── concepts/   # Topics and themes
│   ├── entities/   # People, orgs, models
│   ├── sources/    # Raw file summaries
│   └── comparisons/# Synthesized analyses
├── raw/            # Immutable source material
│   ├── articles/
│   ├── papers/
│   ├── code-examples/
│   └── decisions/
└── schema.md       # Module-specific schema
```

## Quick Stats

- **Wiki Pages:** 0
- **Raw Sources:** 0
- **Last Ingest:** None
- **Last Query:** None
- **Last Lint:** None

---

**Status:** 🟢 Initialized, ready for ingest  
**Maintained By:** All AI agents working on Tenant


---

## Fonte: `docs/wiki/overviews/tenant-module.md`

---
title: "tenant module"
tags: [documentation]
created: 2026-09-26
qmd: "tenant module"
issues: []
discussions: []
type: overview
module: Tenant
sources:
  - ../../../module.md
  - ../../philosophy-2.md
  - ../../../configuration.md
  - ../../../structure.md
confidence: high
updated: 2026-04-15
---

# Tenant Module — Overview

> **Ruolo**: Multi-tenancy per monolite Laraxot — isolamento completo dati, DB-per-tenant, domain routing, configurazione per-tenant.

## Responsabilità del Modulo

Il modulo Tenant fornisce il layer di **multi-tenancy**:

- Isolamento dati tra tenant (database-per-tenant pattern)
- Tenant identification: subdomain, domain, header, API key
- Dynamic database connection switching per HTTP request
- Configurazione e feature toggle per-tenant
- Resource management e usage tracking per-tenant
- Tenant lifecycle: bootstrap, migration, migration sync

## Filosofia Core

**Sovranità digitale distribuita**:
1. **Isolamento Sovrano** — ogni tenant è entità autonoma con piena sovranità sui propri dati
2. **Segregazione Assoluta** — dati di un tenant non contaminano MAI quelli di un altro
3. **Blast Radius** — ogni errore impatta SOLO il tenant coinvolto
4. **Privacy by Architecture** — isolamento strutturale, non procedurale

**Governance multi-livello**: Super Admin → Tenant Owner → Tenant Users → Sistema (enforcement automatico)

## Architettura

```
HTTP Request → TenantResolver → TenantManager → Database Switch → Application
     ↓
Tenant Detection → Configuration Load → Bootstrap → Response
```

### Layer Stack

| Layer | Componenti |
|-------|-----------|
| Identification | TenantResolver, TenantMiddleware, TenantRouteManager, ApiTenantDetector |
| Management | TenantManager, TenantRepository, TenantConfigService, TenantLifecycleService |
| Database | TenantDatabaseManager, ConnectionManager, MigrationManager, SchemaIsolationService |
| Resource | ResourceManager, UsageTracker, LimitEnforcer, BillingIntegration |

## Modelli Core

| Modello | Scopo | Note |
|---------|-------|------|
| `Tenant` | Entità tenant principale | Con domain, config, stato |
| `Domain` | Dominio/subdomain del tenant | Routing e identification |
| `XraData` | Configurazione XRA per tenant | Sushi → JSON models |

**3 tabelle core**: Tenant, Domain, TenantUser (relazione) — minimalismo zen.

## Tenant Identification

```php
// Subdomain-based detection (priorità 1)
// tenant1.app.com → Tenant::where('subdomain', 'tenant1')

// Domain-based (priorità 2)
// tenant.com → Tenant::where('domain', 'tenant.com')

// API key (priorità 3)
// Header: X-Tenant-Key: <key>
```

## Database Isolation

```php
// Connection switching automatico via Middleware
// Ogni tenant ha la propria connessione DB configurata dinamicamente
// config/database.php viene modificato runtime per il tenant corrente

// In Xot: tutti i model usano connection scoping automatico
// via XotData → getTenantConnection()
```

## Sushi → JSON Models

Il modulo Tenant usa il trait `SushiToJson` per modelli configurazione:
- Invece di DB, i dati risiedono in file JSON (`resources/json/`)
- Modificabile senza migrazioni (es. elenco moduli abilitati, morph map)
- PHPStan-safe: no suppress, type-safe JSON reading

## Utilizzo Cross-Module

Tutti gli altri moduli del progetto sono automaticamente multi-tenant via Xot:
- `XotData::getTenantId()` — recupero tenant corrente
- Model scoping automatico via `Updater` trait (created_by, updated_by)
- Connection switching trasparente per query Eloquent

## Cross-References

- [[../../../../../../laravel/Modules/Xot/docs/wiki/overviews/xot-module|Xot Module]] — XotData, XotBaseModel, connection scoping
- [[../../../../../../laravel/Modules/User/docs/wiki/overviews/user-module|User Module]] — utenti per tenant

## Raw Sources Prioritari

- `module.md` — funzionalità implementate, architettura stack
- `../../philosophy-2.md` — sovranità, isolamento, etica, zen
- `configuration.md` — configurazione base, dipendenze
- `traits/sushi-to-json.md` — pattern JSON models
- `it/config/` — file configurazione per tenant


---

## Fonte: `docs/wiki/reference/raccolta-conoscenza.md`

---
title: "Tenant · Conoscenza"
type: reference
qmd: "Tenant Conoscenza indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Tenant · Conoscenza

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Digest parcheggio](#archive-parcheggio-2c628b6062) · `digests/archive-parcheggio.md`
- [Digest raw](#archive-raw-bb1010fc52) · `digests/archive-raw.md`
- [Agenti: wiki Tenant](#agents-34947056f5) · `wiki/agents.md`
- [Structure](#structure-79b465e5df) · `wiki/architecture/structure.md`
- [Second Brain Local Discipline (stub modulo)](#second-brain-local-discipline-3dfc91984d) · `wiki/concepts/second-brain-local-discipline.md`
- [XotBaseResourceTable Columns Enforcement — Tenant Module](#xotbase-table-columns-enforcement-4342b35c33) · `wiki/concepts/xotbase-table-columns-enforcement.md`
- [module-purpose.md](#module-purpose-b541e8f6f9) · `wiki/module-purpose.md`
- [Topic app](#app-c815d06c12) · `wiki/topics/app.md`

<a id="archive-parcheggio-2c628b6062"></a>

## Digest parcheggio

Fonte `digests/archive-parcheggio.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Digest parcheggio"
type: digest
status: active
qmd: "digest ceiling 100 archive-parcheggio"
~~~

</details>

# Digest parcheggio

Sorgenti fuse da `parcheggio/` (1 file):

- `parcheggio/README.md` — File parcheggiati — Tenant


<a id="archive-raw-bb1010fc52"></a>

## Digest raw

Fonte `digests/archive-raw.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Digest raw"
type: digest
status: active
qmd: "digest ceiling 100 archive-raw"
~~~

</details>

# Digest raw

Sorgenti fuse da `raw/` (8 file):

- `raw/README.md` — Raw LLM Wiki Sources
- `raw/index.md` — Raw Sources — Tenant
- `raw/root-import/license-renamed.md` — license-renamed
- `raw/root-import/readme.en-renamed.md` — Tenant
- `raw/root-import/changelog.md` — Changelog
- `raw/root-import/readme.it-renamed.md` — Tenant
- `raw/root-import/readme-en.md` — Tenant
- `raw/root-import/readme-it.md` — Tenant


<a id="agents-34947056f5"></a>

## Agenti: wiki Tenant

Fonte `wiki/agents.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Agenti: wiki Tenant"
type: reference
created: 2026-07-14
updated: 2026-12-16
~~~

</details>

# AGENTS.md — wiki Tenant

Fonte canonica: [istruzioni per le wiki di moduli e temi](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#documenti-condensati-a67bf47cb7). Indice di questa wiki: index.md.


<a id="structure-79b465e5df"></a>

## Structure

Fonte `wiki/architecture/structure.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Structure"
module: "Tenant"
type: concept
tags: [structure]
created: 2026-07-14
updated: 2026-07-14
qmd: "structure"
related:
  - "./phpstan-corrections-january.md"
~~~

</details>




<a id="second-brain-local-discipline-3dfc91984d"></a>

## Second Brain Local Discipline (stub modulo)

Fonte `wiki/concepts/second-brain-local-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "second brain local discipline"
issues: []
discussions: []
title: "Second Brain Local Discipline (stub modulo)"
type: concept
tags: [second-brain, stub-canonical-xot]
created: "2026-05-22"
updated: "2026-05-22"
~~~

</details>

# Contratto wiki locale — stub

Politica LLM‑wiki condivisa: **fonte canonica** con il corpo del contratto nella wiki modulo **Xot**:

**[second-brain-local-discipline.md](../../../../Xot/docs/wiki/concepts/second-brain-local-discipline.md)**

Aggiornare il contratto generico solo lì; in questa wiki tenere solo decisioni/procedure **specifiche di questo modulo**.


<a id="xotbase-table-columns-enforcement-4342b35c33"></a>

## XotBaseResourceTable Columns Enforcement — Tenant Module

Fonte `wiki/concepts/xotbase-table-columns-enforcement.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "xotbase table columns enforcement"
issues: []
discussions: []
title: "XotBaseResourceTable Columns Enforcement — Tenant Module"
type: concept
sources: []
confidence: high
created: 2026-05-07
updated: 2026-05-07
tags: [xotbase, filament, tables, enforcement]
related:
  - ../../../../../../docs/wiki/concepts/xotbase-table-columns-enforcement.md
~~~

</details>

# Tenant Module: XotBaseResourceTable Columns

1 Table file populated with columns from the Domain model (Sushi-based).

Resources: Domain

- **DomainsTable**: id, name (Sushi model — columns defined in `getRows()` or `$fillable`)


<a id="module-purpose-b541e8f6f9"></a>

## module-purpose.md

Fonte `wiki/module-purpose.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "module-purpose.md"
type: concept
status: active
module: "Tenant"
tags: [docs, tenant, bmad]
created: 2026-10-06
updated: 2026-10-06
qmd: "purpose modulepurposemd"
~~~

</details>

# Tenant — Scopo modulo
Multi-tenancy: risoluzione configurazione per host (`SERVER_NAME` → config/host/), isolamento tenant, modelli tenant-aware. Provider `Filament/AdminPanelProvider` base `XotBasePanelProvider`.


<a id="app-c815d06c12"></a>

## Topic app

Fonte `wiki/topics/app.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic app"
type: digest
status: active
qmd: "digest ceiling 100 app"
~~~

</details>

# Topic app

Sintesi automatica di 3 documenti (chiave `app`).

## app

_Fonte: `app.md`_



## app

_Fonte: `bmad/app.md`_



## Versione HEAD

_Fonte: `it/config/app.md`_

~~~php
return [
    'timezone' => 'Europe/Rome',
    'locale' => 'it',
    'currency' => 'EUR',
    'date_format' => 'd/m/Y',
    'time_format' => 'H:i',
    'datetime_format' => 'd/m/Y H:i',
];
~~~
### Versione HEAD

## Collegamenti tra versioni di app.md
* [app.md](../../../xot/docs/install/app.md)
* [app.md](../../../tenant/docs/it/config/app.md)

### Versione Incoming

---


---

## Fonte: `docs/wiki/resource-table-columns.md`

---
title: "resource table columns"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "resource table columns"
issues: []
discussions: []
---

# Colonne delle Resource — verifica 2026-09-10

## Evidenze e decisioni

Domain usa Sushi e GetDomainsArrayAction: righe contenenti soltanto id e name, entrambi stringhe uguali. Nessuna data di creazione/modifica di dominio disponibile.

## Contratto e verifica

Ogni getTableColumns restituisce array<string, Column>. Le colonne primarie supportano lettura e ricerca; metadati tecnici restano selezionabili. Nessun campo aggiunto senza evidenza nel modello e nello schema/produttore Sushi. QMD search tentato prima delle modifiche: indisponibile per incompatibilità ABI better-sqlite3 (127/147); consultati direttamente sorgenti e documentazione.


---

## Fonte: `docs/wiki/rules/index.md`

---
qmd: "Index"
issues: []
discussions: []
title: "Index"
type: index
created: 2026-05-11
updated: 2026-05-11
tags: [rules, index, on-demand]
related:
  - ../rules/00-TRIGGER_MAP.md
  - ../rules/on-demand-pattern.md
---

# Rules Index

Le Rules progettuali vivono qui, nel wiki del Module **Tenant**, e vengono caricate **on-demand**.

> Vedi anche → [Trigger Map](../rules/00-TRIGGER_MAP.md)

## Regola

1. individua il trigger del task
2. consulta `../rules/00-TRIGGER_MAP.md`
3. se serve, esegui `qmd search "<topic>"`
4. leggi solo la Rules wiki pertinente

## Pattern di caricamento

| Pattern | Comando |
|---------|---------|
| Carica Rules specifica | `Read ../rules/<name>.md` |
| Ricerca semantica | `qmd search "<topic>"` |
| Via trigger map | Consulta `../rules/00-TRIGGER_MAP.md` |

## Note

- La sorgente di verita' per le Rules e' sempre il wiki locale
- Non embeddare Rules nei prompt di avvio
- Per Rules globali, consulta il [wiki root](../../docs/wiki/rules/index.md)

## Aggiungere una Nuova RULES

1. Crea `../rules/<nome>.md` con contenuto completo
2. Aggiungi la voce in `../rules/00-TRIGGER_MAP.md`
3. Aggiorna questo indice se la Rules e' ricorrente
4. Committa: `docs: add rules <nome>`



---

## Fonte: `docs/wiki/schema.md`

---
type: note
updated: 2026-09-26
qmd: "Schema"
issues: []
discussions: []
title: Wiki Schema
description: Schema e convenzioni per la manutenzione della wiki
tags:
  - schema
  - conventions
  - llm-instructions
created: 2026-04-15
---

# Wiki Schema - Tenant

Istruzioni per l'LLM su come mantenere questa wiki.

## Struttura

```
docs/
├── wiki/
│   ├── index.md           # Catalogo
│   ├── log.md             # Registro
│   ├── schema.md          # Questo file
│   ├── concepts/          # Pattern, architettura
│   ├── entities/          # Modelli, azioni
│   ├── sources/           # Doc esterna
│   └── comparisons/       # Tabelle comparative
└── raw/                   # Sorgenti immutable
```

## Convenzioni

- File: kebab-case (es. `entity-user.md`)
- Frontmatter: title, description, tags, created
- Cross-ref: `[Link](../concepts/name.md)`
- NON modificare mai `docs/raw/`


---

## Fonte: `docs/wiki/tenantidentification.md`

---
title: "Tenantidentification"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "Tenantidentification"
issues: []
discussions: []
module: Tenant
concept: Tenant Identification
last_updated: 2026-04-15
---

# Tenant Identification

The process of identifying the correct tenant context for every incoming request is handled automatically by the **GetTenantNameAction**.

## 1. Resolution Strategies

The system uses several fallback strategies to resolve the tenant name:

### Subdomain Strategy
The primary method for development and production subdomains.
- **Development**: `{tenant}.localhost` → `tenant`
- **Production**: `{tenant}.ptvx.it` → `tenant`

### Custom Domain Strategy
For "White-Label" support, custom domains are mapped to tenant slugs using a configuration file or a Sushi model.
- Example: `acme-custom-domain.com` → `tenant_acme`

### Default Fallback
If no tenant is identified, the system falls back to the `default` tenant specified in `config('app.tenant_default')`.

## 2. Implementation: GetTenantNameAction

The logic resides in `app/Actions/GetTenantNameAction.php`. It parses the `$_SERVER['SERVER_NAME']` and performs the necessary lookups.

## 3. Performance
To ensure zero overhead, the identification result is cached for the duration of the request. In production, Redis can be used to cache domain mappings globally.

## 4. Verification
You can verify the current tenant context using the `TenantService`:

```php
$tenantName = TenantService::getName();
```

---
**Related Pages:**
- [[Tenant Module Architecture]]
- [[Configuration Distribution]]
- [[Sushi Models]]


---

## Fonte: `docs/wiki/topics/00-index.md`

---
title: "Topic 00-index"
type: digest
status: active
qmd: "digest ceiling 100 00-index"
---

# Topic 00-index

Sintesi automatica di 3 documenti (chiave `00-index`).

## Indice BMAD — Tenant

_Fonte: `bmad/00-index.md`_

# Indice BMAD — Tenant

- [Purpose](./purpose.md)
- [Architecture](architecture-01.md)
- [Epics](./epics.md)
- [Decision log](./decision-log.md)
- [Brainstorming](./brainstorming.md)
- [Audit](./audit.md) → [Audit dettagliato](./audits/tenant-audit.md)
- [Piano di miglioramento](./piano-miglioramento.md) (parzialmente superato dall'audit 2026-11-16)
- [Story audit modulo](./stories/0031-module-bmad-audit.story.md)
- [ECC](../ecc/00-index.md)
- [Purpose root](../purpose.md)

## Roadmap Index - Tenant

_Fonte: `roadmap/00-index.md`_

# Roadmap Index - Tenant

## Scope

Questo piano copre il module **Tenant** e le sue integrazioni principali.

## Files

- [Current State](./current-state.md)
- [Goals](./goals.md)
- [Workstreams](./workstreams.md)
- [Milestones](./milestones.md)
- [Risks](05-risks.md)

## Note operative

- Tenere il piano aggiornato con cambiamenti architetturali.
- Inserire date reali e owner quando disponibili.

---

<!-- Merged from 00-index.md, which collided with this file on case-insensitive filesystems. -->

---
title: "Roadmap Index - Tenant"
module: "Tenant"
type: concept
tags: [00, INDEX]
created: 2026-07-14
updated: 2026-07-14

## Tenant Module — Documentation Index

_Fonte: `wiki/00-index.md`_

# Tenant Module — Documentation Index

**Path**: `laravel/Modules/Tenant/docs/`  
**Updated**: 2026-07-01  
**Status**: Multi-tenant core module

---

## 🎯 Quick Start

**Multi-tenancy 101**: [tenantidentification.md](./wiki/tenantidentification.md) — How tenants are identified and isolated  
**Architecture**: [architecture.md](./wiki/architecture.md) — System design and data flow  
**Configuration**: See **Multi-Tenant Config** section below ⬇️

---

## 📋 Hub Canonici (Core Files)

### Wiki (Sacred — Do Not Delete)
- **[wiki/index.md](./wiki/index.md)** — Operating manual for LLM agents
- **[wiki/architecture.md](./wiki/architecture.md)** — Multi-tenant system design
- **[wiki/tenantidentification.md](./wiki/tenantidentification.md)** — How tenants are identified
- **[wiki/configurationdistribution.md](./wiki/configurationdistribution.md)** — Config per tenant
- **[wiki/schema.md](./wiki/schema.md)** — Database schema reference

### Roadmap
- **[roadmap/00-index.md](./roadmap/00-index.md)** — Q4 2025 roadmap and phases
- **[roadmap/vision.md](../roadmap/vision.md)** — Long-term vision
- **[roadmap/tenant-isolation.md](../roadmap/tenant-isolation.md)** — Data isolation strategy


---

## Fonte: `docs/wiki/topics/about.md`

---
title: "Topic about"
type: digest
status: active
qmd: "digest ceiling 100 about"
---

# Topic about

Sintesi automatica di 3 documenti (chiave `about`).

## about

_Fonte: `about.md`_



## about

_Fonte: `bmad/about.md`_



## module_tenant

_Fonte: `it/about.md`_

# module_tenant

Il pacchetto Laravel module_tenant è un pacchetto che consente agli sviluppatori di configurare facilmente il multitenant nei loro applicazioni Laravel.

Per installare il pacchetto, puoi utilizzare Composer eseguendo il seguente comando:
```bash
composer require laraxot/module_tenant
```

Una volta installato il pacchetto, puoi registrare il provider di servizi nel file config/app.php aggiungendo la seguente riga all'array providers:

```bash
Laraxot\ModuleTenant\TenantServiceProvider::class,
```

Per pubblicare il file di configurazione del pacchetto, puoi eseguire il seguente comando:

```bash
php artisan vendor:publish --provider="Laraxot\ModuleTenant\TenantServiceProvider"
```

Ciò creerà un file config/module_tenant.php dove è possibile personalizzare le impostazioni del pacchetto.

Per creare un tenant, puoi utilizzare il comando Artisan laraxot:tenant. Ad esempio, per creare un tenant con il nome acme, puoi eseguire il seguente comando:

```bash
php artisan laraxot:tenant acme
```


---

## Fonte: `docs/wiki/topics/activitylog.md`

---
title: "Topic activitylog"
type: digest
status: active
qmd: "digest ceiling 100 activitylog"
---

# Topic activitylog

Sintesi automatica di 3 documenti (chiave `activitylog`).

## activitylog

_Fonte: `activitylog.md`_



## activitylog

_Fonte: `bmad/activitylog.md`_



## activitylog

_Fonte: `it/config/activitylog.md`_

<?php

return [

    /*
     * If set to false, no activities will be saved to the database.
     */
    'enabled' => env('ACTIVITY_LOGGER_ENABLED', true),

    /*
     * When the clean-command is executed, all recording activities older than
     * the number of days specified here will be deleted.
     */
    'delete_records_older_than_days' => 365,

    /*
     * If no log name is passed to the activity() helper
     * we use this default log name.
     */
    'default_log_name' => 'default',

    /*
     * You can specify an auth driver here that gets user models.
     * If this is null we'll use the current Laravel auth driver.
     */
    'default_auth_driver' => null,

    /*
     * If set to true, the subject returns soft deleted models.
     */


---

## Fonte: `docs/wiki/topics/auth.md`

---
title: "Topic auth"
type: digest
status: active
qmd: "digest ceiling 100 auth"
---

# Topic auth

Sintesi automatica di 3 documenti (chiave `auth`).

## auth

_Fonte: `auth.md`_



## auth

_Fonte: `bmad/auth.md`_



## Versione HEAD

_Fonte: `it/config/auth.md`_

<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    |
    | This option controls the default authentication "guard" and password
    | reset options for your application. You may change these defaults
    | as required, but they're a perfect start for most applications.
    |
    */

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    |
    | Next, you may define every authentication guard for your application.
    | Of course, a great default configuration has been defined for you
    | here which uses session storage and the Eloquent user provider.
    |


---

## Fonte: `docs/wiki/topics/duplicate-methods.md`

---
title: "Topic duplicate-methods"
type: digest
status: active
qmd: "digest ceiling 100 duplicate-methods"
---

# Topic duplicate-methods

Sintesi automatica di 3 documenti (chiave `duplicate-methods`).

## Analisi Metodi Duplicati - Modulo Tenant

_Fonte: `duplicate-methods-analysis.md`_

# Analisi Metodi Duplicati - Modulo Tenant

**Totale Gruppi di Duplicati**:

## Sommario Esecutivo

Questo documento identifica i metodi duplicati nel modulo **Tenant** che potrebbero beneficiare di refactoring.

### Statistiche

| Tipo Refactoring | Conteggio |
|------------------|----------:|
| **Trait** | 0 |
| **Base Class** | 0 |
| **Interface** | 7 |
| **Altro** | 1 |

## Dettaglio Metodi Duplicati

### 1. Metodo: `trans`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ⚠️ 66%

**Trovato in  file3 file**:

- `TransArrayAction::trans` - [Modules/Lang/app/Actions/TransArrayAction.php:44](Modules/Lang/app/Actions/TransArrayAction.php) (Modulo: Lang)
- `TransCollectionAction::trans` - [Modules/Lang/app/Actions/TransCollectionAction.php:43](Modules/Lang/app/Actions/TransCollectionAction.php) (Modulo: Lang)
- `TenantService::trans` - [Modules/Tenant/app/Services/TenantService.php:347](Modules/Tenant/app/Services/TenantService.php)

**Signature**:

## Report: Metodi con nome duplicato nei moduli e nei temi

_Fonte: `duplicate-methods-report.md`_

# Report: Metodi con nome duplicato nei moduli e nei temi

## Introduzione
Questo documento elenca i metodi PHP presenti nei sotto‑directory `laravel/Modules` e `laravel/Themes` che compaiono più di una volta nel codicebase.  
L’analisi è stata effettuata mediante **grep** ricorsivo sui file `.php` e il conteggio delle occorrenze è mostrato per ciascun metodo.

## Metodologia
```bash
grep -rhE "function\s+[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" laravel/Modules --include="*.php" | \
  grep -oE "[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" | \
  sed 's/($//' | \
  sort | \
  uniq -c | \
  sort -rn
```

Il comando restituisce il numero di occorrenze di ogni firma di metodo (`function nome()`).  
Sono stati considerati tutti i metodi pubblici, protetti e privati dichiarati all’interno dei file PHP dei moduli e dei temi.

## Risultati
Di seguito la classifica dei metodi più frequenti (solo quelli con più di una occorrenza).

| Conteggio | Nome metodo |
|---------|-------------|
| 500 | `up` |
| 467 | `definition` |
| 463 | `execute` |
| 320 | `down` |
| 257 | `getFormSchema` |
| 208 | `__construct` |

## Metodi duplicati — Tenant

_Fonte: `duplicate-methods.md`_

# Metodi duplicati — Tenant

Analisi sintetica dei metodi PHP con lo stesso nome all’interno di questo ambito.

- File PHP analizzati: **76**
- Metodi duplicati trovati: **26**

## Metodi duplicati

| Metodo | Occorrenze | Note |
|--------|----------|------|
| `execute` | 13 | candidato a trait/helper |
| `definition` | 11 | candidato a trait/helper |
| `active` | 6 | candidato a trait/helper |
| `casts` | 5 | candidato a trait/helper |
| `getJsonFile` | 5 | candidato a trait/helper |
| `run` | 5 | candidato a trait/helper |
| `canResolve` | 4 | candidato a trait/helper |
| `getRows` | 4 | candidato a trait/helper |
| `getSushiRows` | 4 | candidato a trait/helper |
| `inactive` | 4 | candidato a trait/helper |
| `resolve` | 4 | candidato a trait/helper |
| `authId` | 2 | possibile duplicazione |
| `ensureDirectoryExists` | 2 | possibile duplicazione |
| `findRowIndexById` | 2 | possibile duplicazione |
| `getFormSchema` | 2 | possibile duplicazione |
| `getOriginalConfig` | 2 | possibile duplicazione |
| `getTenantConfig` | 2 | possibile duplicazione |
| `highPriority` | 2 | possibile duplicazione |
| `loadExistingData` | 2 | possibile duplicazione |


---

## Fonte: `docs/wiki/topics/get-tenant.md`

---
title: "Topic get-tenant"
type: digest
status: active
qmd: "digest ceiling 100 get-tenant"
---

# Topic get-tenant

Sintesi automatica di 6 documenti (chiave `get-tenant`).

## GetTenantConfigArrayAction

_Fonte: `contracts/get-tenant-config-array-action.md`_

# GetTenantConfigArrayAction

Legge il file `config/<tenant>/<name>.php` e restituisce il suo array. Codice: `app/Actions/Config/GetTenantConfigArrayAction.php:11-40`.

## Input

- `string $name`: nome del file senza estensione (riga 18). Il percorso passa da `GetTenantFilePathAction`.

## Output

- `array<string, mixed>`: contenuto del file, con chiavi intere convertite in stringa (righe 32-38).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `TENANT-CFG-ARR-INV-1` | File mancante, errore di esecuzione o valore non array producono `[]` senza errore. | righe 22-30 (`catch Throwable`) | `tests/Unit/Actions/Config/GetTenantConfigArrayActionTest.php` |
| `TENANT-CFG-ARR-INV-2` | Le chiavi intere diventano stringhe. | righe 34-36 | `tests/Unit/Actions/Config/GetTenantConfigArrayActionTest.php` |
| `TENANT-CFG-ARR-INV-3` | Un nome con traversal o assoluto lancia `InvalidArgumentException` e non viene inghiottito, perché la chiamata a `GetTenantFilePathAction` è fuori dal `try`. | riga 20 | `tests/Unit/Actions/Config/GetTenantFilePathActionTest.php` (copertura via dipendenza) |

## Effetti collaterali

Legge il file con `File::getRequire`, quindi esegue il PHP del file di configurazione. Nessuna scrittura, nessun evento, nessuna cache.

## Errori

- `InvalidArgumentException` dal percorso (riga 20): propagata.
- Qualunque `Throwable` durante la lettura del file: inghiottito e trasformato in `[]` (riga 24). Il chiamante non può distinguere "fi

## GetTenantConfigNamesAction

_Fonte: `contracts/get-tenant-config-names-action.md`_

# GetTenantConfigNamesAction

Elenca i file di configurazione PHP della cartella del tenant corrente. Codice: `app/Actions/Config/GetTenantConfigNamesAction.php:13-37`.

## Input

- Nessun parametro. Il tenant viene da `GetTenantNameAction` (riga 22) e la cartella da `config_path()` (riga 24).

## Output

- `array<int, array{id:int,name:string}>`: per ogni file `.php` della cartella, `name` è il nome senza estensione e `id` è la posizione 1-based (righe 29-36).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `TENANT-CFG-NAMES-INV-1` | Sono elencati solo file con estensione `php`; la ricerca non è ricorsiva. | riga 30 e `File::files` (riga 27) | `tests/Unit/Actions/Config/GetTenantConfigNamesActionTest.php` |
| `TENANT-CFG-NAMES-INV-2` | `id` è sequenziale da 1 nell'ordine restituito da `File::files`, che non è ordinato esplicitamente. | righe 31-32 | nessuno (l'ordine non è fissato dai test) |

## Effetti collaterali

Legge la cartella. Nessuna scrittura.

## Errori

- Nessuna gestione esplicita. Se la cartella non esiste, l'errore di `File::files` si propaga (da verificare sul comportamento del framework).

## Non fa

## GetTenantConfigPathAction

_Fonte: `contracts/get-tenant-config-path-action.md`_

# GetTenantConfigPathAction

Costruisce la chiave di configurazione Laravel che punta a una voce del tenant corrente. Codice: `app/Actions/Config/GetTenantConfigPathAction.php:10-19`.

## Input

- `string $key`: chiave relativa, ad esempio `app.name`.

## Output

- `string`: `<tenant con '.' al posto di '/'>.<key>` (riga 18). Esempio: tenant `local/ptvx` e chiave `app.name` producono `local.ptvx.app.name`.

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `TENANT-CFG-PATH-INV-1` | Ogni `/` del nome tenant diventa `.`. | riga 18 | `tests/Unit/Actions/Config/GetTenantConfigPathActionTest.php` |
| `TENANT-CFG-PATH-INV-2` | `$key` non viene validato né normalizzato. | riga 18 | nessuno |

## Effetti collaterali

Nessuno: legge solo il nome tenant da `GetTenantNameAction`, che a sua volta legge la richiesta corrente.

## Errori

- Nessuna eccezione propria.

## Non fa

## GetTenantFilePathAction

_Fonte: `contracts/get-tenant-file-path-action.md`_

# GetTenantFilePathAction

Calcola il percorso di un file di configurazione o contenuto del tenant corrente. È il punto di isolamento dei file tra tenant. Codice: `app/Actions/Config/GetTenantFilePathAction.php:12-68`.

## Input

- `string $filename`: percorso relativo al tenant (ad esempio `xra.php` o `database/content/pages.json`).

## Output

- `string`: percorso assoluto `base_path('config/<tenant>/<filename>')` con separatori di directory della piattaforma (riga 44).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `TENANT-PATH-INV-1` | Un nome assoluto, con byte NUL o con un segmento `..` (anche con `\`) è rifiutato con `InvalidArgumentException`. | righe 18-21 | `tests/Unit/Actions/Config/GetTenantFilePathActionTest.php`, `tests/Feature/TenantConfigIsolationTest.php` |
| `TENANT-PATH-INV-2` | Il percorso sta sempre sotto `config/<nome tenant corrente>/`. | riga 24 | `tests/Feature/TenantConfigIsolationTest.php` |
| `TENANT-PATH-INV-3` | Solo in test unitari, i file `database/content/` sono rediretti su una copia usa-e-getta in `storage/framework/testing/tenant-content/<tenant>/`; le altre config restano reali. | righe 29-41 | `tests/Unit/Actions/Config/GetTenantFilePathActionTest.php` |

## Effetti collaterali

Normalmente nessuno (calcolo di stringa). Solo con `runningUnitTests()` e prefisso `database/content/`: la prima volta per processo `prepareTestingContent` cancella e ricrea la copia di test (righe 55-68) e copia il file o 

## GetTenantModulesAction

_Fonte: `contracts/get-tenant-modules-action.md`_

# GetTenantModulesAction

Elenca i moduli abilitati per il tenant corrente. Codice: `app/Actions/Modules/GetTenantModulesAction.php:15-62`.

## Input

- Nessun parametro. Legge `modules_statuses.json` del tenant tramite `GetTenantFilePathAction` (riga 24).

## Output

- `array<int, string>`: nomi dei moduli con valore `true` nel file e con cartella `Modules/<nome>` presente (righe 45-61).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `TENANT-MODULES-INV-1` | Un modulo è incluso solo se il suo valore è vero e la cartella esiste. | righe 49-59 | `tests/Unit/Actions/TenantAdditionalActionsTest.php` (riferimento alla classe) |
| `TENANT-MODULES-INV-2` | Se il JSON non è un array, il risultato è `[]`. | righe 33-35 | nessuno |

## Effetti collaterali

Solo lettura del file e del filesystem. Nessuna scrittura.

## Errori

- File mancante: `File::get` lancia, fuori dal `try`, quindi l'eccezione si propaga.
- JSON non valido: `Exception` con messaggio, percorso del file e riga (righe 27-31).

## Non fa

## GetTenantNameAction

_Fonte: `contracts/get-tenant-name-action.md`_

# GetTenantNameAction

Risolve il nome del tenant corrente dall'host. Tutto l'isolamento dei file tenant dipende da questo valore. Codice: `app/Actions/GetTenantNameAction.php:22-170`.

## Input

- Nessun parametro. Usa `SERVER_NAME`, l'header `Host` (fuori dalla console) e `config('app.url')`.

## Output

- `string`: percorso del tenant sotto `config/` con separatore `/` (ad esempio `local/ptvx`), oppure `localhost`.

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `TENANT-NAME-INV-1` | Il risultato non è mai vuoto: l'ultimo ripiego è `localhost` (riga 46). | righe 44-46 | `tests/Unit/Actions/GetTenantNameActionTest.php` |
| `TENANT-NAME-INV-2` | L'host perde `www.`, è spezzato sui punti, ogni parte è slugata e l'ordine è invertito (`foo.example.com` diventa `com/example/foo`). | righe 36-42 | `tests/Unit/Actions/GetTenantNameActionTest.php` |
| `TENANT-NAME-INV-3` | Si prova il percorso completo; con più di due parti si prova anche quello senza l'ultima parte; poi l'host di `app.url`. | righe 44-45, 52-83 | `tests/Unit/Actions/GetTenantNameActionTest.php` |
| `TENANT-NAME-INV-4` | Se l'host è un symlink verso un'altra config, il nome è il percorso reale sotto `config_path()`, non l'alias. | righe 90-104 | nessuno individuato |
| `TENANT-NAME-INV-5` | `SERVER_NAME` vuoto o loopback (`127.0.0.1`, `::1`, `localhost`) è ignorato a favore dell'header `Host` (fuori dalla console), poi di `app.url`. | righe 114-134 | `tests/Feature/TenantConf


---

## Fonte: `docs/wiki/topics/legacy-roadmap.md`

---
title: "Topic legacy-roadmap"
type: digest
status: active
qmd: "digest ceiling 100 legacy-roadmap"
---

# Topic legacy-roadmap

Sintesi automatica di 3 documenti (chiave `legacy-roadmap`).

## 🎯 TENANT MODULE - ROADMAP 2025

_Fonte: `roadmap/legacy/legacy-roadmap-x.md`_

# 🎯 TENANT MODULE - ROADMAP 2025

**Modulo**: Tenant ([Description])  
**Status**: 0% COMPLETATO  
**Priority**: LOW  
**PHPStan**: 🚧 Level 0 (N/A errori)  
**Filament**: 🚧 4.x Compatibile  

---

## 🎯 MODULE OVERVIEW

Il modulo **Tenant** [descrizione del modulo].

### 🏗️ Architettura Modulo
```
Tenant Module
├── 🏛️ Core Features
│   ├── [Feature 1]
│   ├── [Feature 2]
│   └── [Feature 3]
│
├── 🔧 Services
│   ├── [Service 1]
│   ├── [Service 2]
│   └── [Service 3]
│
└── 🛠️ Utilities
    ├── [Utility 1]
    ├── [Utility 2]

## Tenant Module Roadmap 2026

_Fonte: `roadmap/legacy/legacy-roadmap.md`_

# Tenant Module Roadmap 2026

## 🏢 Sacred Philosophy: "One Application, Many Worlds"

**Zen Principle**: The Tenant module embodies the art of **invisible omnipresence** - creating complete digital universes for each customer while maintaining a single codebase. Each tenant exists in perfect isolation, unaware of others, yet shares the same underlying infrastructure.

## 🎯 Mission Statement

Transform multi-tenancy from a technical constraint into an **architectural superpower**, providing:
- **Perfect Isolation**: Each tenant has their own universe of data and configuration
- **Seamless Experience**: Tenants feel like they have a dedicated application
- **Operational Efficiency**: Single deployment, multiple customers
- **Dynamic Configuration**: Runtime tenant-aware behavior without restarts

---

## 📊 Current Architecture Assessment

### ✅ Architectural Strengths

#### 1. **TenantService Facade Pattern**
- **Philosophy**: Clean API hiding complex tenant resolution logic
- **Implementation**: All business logic delegated to dedicated Actions
- **Benefits**: Stable public interface, testable components, queue-friendly operations

#### 2. **SushiToJson Multi-Tenant Data System**
- **Innovation**: JSON-based data storage with perfect tenant isolation
- **Path**: `config/{tenant_name}/database/content/{table}.json`
- **Architecture**: In-memory Eloquent models with file-based persistence
- **Power**: Database-like operations without database complexity

## Roadmap Tenant

_Fonte: `roadmap/legacy-roadmap-2.md`_

# Roadmap Tenant

Roadmap operativo del module **Tenant**, suddiviso in file tematici.

## Indice

- [00-index](roadmap/00-index.md)
- [01-current-state](./current-state.md)
- [02-goals](./goals.md)
- [03-workstreams](./workstreams.md)
- [04-milestones](./milestones.md)
- [05-risks](05-risks.md)

## Regola

Aggiornare prima i file in `docs/roadmap/`, poi questo indice se cambia la struttura.


---

## Fonte: `docs/wiki/topics/links.md`

---
title: "Topic links"
type: digest
status: active
qmd: "digest ceiling 100 links"
---

# Topic links

Sintesi automatica di 3 documenti (chiave `links`).

## links

_Fonte: `_integration/links.md`_

# links

<!-- Contenuto migrato da _docs/links.txt -->

Laravel Multi-Tenant Applications with Ecotone

https://blog.devgenius.io/laravel-multi-tenant-systems-with-ecotone-e3e5a4751a55

------------------

## links links

_Fonte: `it/links.md`_

# links links

...
### Versione HEAD

## Collegamenti tra versioni di links.md
* [links.md](../../../Gdpr/docs/links.md)
* [links.md](../../../Notify/docs/links.md)
* [links.md](../../../xot/docs/ci/links.md)
* [links.md](../../../xot/docs/open_sources/links.md)
* [links.md](../../../User/docs/links.md)
* [links.md](../../../Lang/docs/links.md)
* [links.md](../../../Job/docs/links.md)
* [links.md](links/links.md)
* [links.md](../../../Cms/docs/links.md)
* [links.md](../../../../themes/one/docs/links.md)

### Versione Incoming

---

## links

_Fonte: `links.md`_

Laravel Multi-Tenant Applications with Ecotone

https://blog.devgenius.io/laravel-multi-tenant-systems-with-ecotone-e3e5a4751a55

------------------


---

## Fonte: `docs/wiki/topics/livewire-widget.md`

---
title: "Topic livewire-widget"
type: digest
status: active
qmd: "digest ceiling 100 livewire-widget"
---

# Topic livewire-widget

Sintesi automatica di 9 documenti (chiave `livewire-widget`).

## Architecture Tenant

_Fonte: `bmad/livewire-widget-architecture.md`_

# Architecture Tenant

Nessun flusso HTTP → widget. Superficie Filament = `DomainResource` + `Pages/Dashboard`; `Filament/Widgets` assente. Il team switcher del chrome è `User\Filament\Widgets\Team\TeamChangeWidget` (User `AdminPanelProvider.php:49-52`), non di Tenant. Verdetto: [livewire-inventory.md](./livewire-inventory.md).

## Brainstorming Tenant

_Fonte: `bmad/livewire-widget-brainstorming.md`_

# Brainstorming Tenant

Scartato: inventare HTTP o widget "per completezza"; scartato un secondo team switcher (quello reale è di User). Tenuto: inventory come gate — [livewire-inventory.md](./livewire-inventory.md).

## Decision log Tenant

_Fonte: `bmad/livewire-widget-decision-log.md`_

# Decision log Tenant

## [2026-09-21] Nessun candidato conversione

Docs only. Inventario chiuso.

## [audit] Verifica completata

`app/Http/Livewire` contiene solo `_components.json` (`[]`). Zero `@livewire`/`<livewire:` nelle viste, provider senza hook (`AdminPanelProvider.php:18` fa solo `parent::panel`), `Filament/Widgets` assente. Team switcher chrome = User `TeamChangeWidget`, Epic 10.1 — Tenant non duplica. Dettagli: [livewire-inventory.md](./livewire-inventory.md).

## Epics Tenant

_Fonte: `bmad/livewire-widget-epics.md`_

# Epics Tenant

Nessun epic di conversione: zero candidati A/B/C verificati in [livewire-inventory.md](./livewire-inventory.md). Per il team switcher vedi User 10.1.

## PRD Tenant

_Fonte: `bmad/livewire-widget-prd.md`_

# PRD Tenant

### FR-T001 [MUST] Nessun FR HTTP→widget.
### FR-T002 [MUST] Non creare un secondo team switcher: quello del chrome è `User\Filament\Widgets\Team\TeamChangeWidget`.

Verdetto: [livewire-inventory.md](./livewire-inventory.md).

## Brief Tenant

_Fonte: `bmad/livewire-widget-product-brief.md`_

# Brief Tenant

Nessuna UI HTTP da portare nel panel. `Http/Livewire` vuoto (solo `_components.json` `[]`); `Filament/Widgets` assente. Team switcher chrome è User 10.1 — Tenant non duplica. Verdetto: [livewire-inventory.md](./livewire-inventory.md).

## Context Tenant

_Fonte: `bmad/livewire-widget-project-context.md`_

# Context Tenant

Costituzione piattaforma: [Xot](livewire-widget-project-context.md). Tenant non riscrive i vincoli: estendere `XotBaseWidget`, mai `Filament\Widgets\Widget` diretto; chrome con `$isDiscovered = false` + FQCN; FO/legal ≠ widget forzato.

Stato verificato: zero `Http\Livewire`, zero widget — [livewire-inventory.md](./livewire-inventory.md).

## Tech spec Tenant

_Fonte: `bmad/livewire-widget-tech-spec.md`_

# Tech spec Tenant

Gate verificato: `find Modules/Tenant/app/Http/Livewire -name '*.php'` = 0 file (solo `_components.json` `[]`). Nessun PHP ora. Dettagli audit: [livewire-inventory.md](./livewire-inventory.md).

## UX Tenant

_Fonte: `bmad/livewire-widget-ux.md`_

# UX Tenant

Nessuna superficie chrome da migrare. Non cambiare layout panel. Vedi [livewire-inventory.md](./livewire-inventory.md).


---

## Fonte: `docs/wiki/topics/modular-monolith.md`

---
title: "Topic modular-monolith"
type: digest
status: active
qmd: "digest ceiling 100 modular-monolith"
---

# Topic modular-monolith

Sintesi automatica di 3 documenti (chiave `modular-monolith`).

## Modular Monolith Architecture for Tenant Module

_Fonte: `modular-monolith-architecture-1.md`_

# Modular Monolith Architecture for Tenant Module

## Overview

This document outlines the architectural guidelines for implementing a modular monolith pattern in the Tenant module, following the principles outlined in the [Architecting Laravel the Right Way](https://medium.com/@mohamadshahkhajeh/architecting-laravel-the-right-way-modular-monoliths-done-right-ef-b8-8f-62d30a8b0efd) article while adhering to our project's standards and conventions.

## Core Principles

1. **Module Autonomy**
   - Each module is a self-contained unit with its own:
     - Domain logic
     - Application services
     - Infrastructure code
     - UI components

2. **Strict Boundaries**
   - Modules communicate through well-defined interfaces
   - No direct dependencies between modules' internals
   - Shared kernel for cross-cutting concerns only

3. **Hexagonal Architecture**
   - Domain layer at the core
   - Application services orchestrating use cases
   - Infrastructure adapters for external concerns

## Directory Structure

```
Tenant/
├── Modules/                    # Feature modules

## Modular Monolith Guidelines for Laravel

_Fonte: `modular-monolith-guidelines-1.md`_

# Modular Monolith Guidelines for Laravel

## Overview
This document outlines the best practices for structuring a Laravel application as a modular monolith. This approach combines the simplicity of monolithic architecture with the scalability and organization of microservices.

## Key Concepts

### What is a Modular Monolith?
A modular monolith is a single application with strictly defined internal modules. Each module owns its domain, exposes minimal interfaces, and hides its internal logic from the rest. This ensures clean separation and future readiness, similar to microservices without the distributed complexity.

### Common Pitfalls in Laravel Monoliths
- Giant controllers
- Bloated service classes
- Cross-module spaghetti logic
- Painful refactors

These issues arise from a lack of structure rather than poor coding practices.

### Structuring a Modular Monolith
- **Modules**: Each module acts like a mini-application with its own domain, application logic, infrastructure, and UI.
- **Domain**: Contains pure business logic.
- **Application**: Handles use cases.
- **Infrastructure**: Manages database access.
- **UI**: Provides HTTP entry points.

### Golden Rules of Modularity
- Each module has a clear purpose (e.g., Billing, Orders, Users).
- Modules hide their internals and expose services or events for external use.
- Modules depend on abstractions, not on other modules' internals.

## modular-monolith-guidelines_1

_Fonte: `modular-monolith-guidelines_1.md`_

See canonical documentation: ../../../Themes/docs/shared-components/modular-monolith-guidelines-1.md


---

## Fonte: `docs/wiki/topics/resolve-tenant.md`

---
title: "Topic resolve-tenant"
type: digest
status: active
qmd: "digest ceiling 100 resolve-tenant"
---

# Topic resolve-tenant

Sintesi automatica di 4 documenti (chiave `resolve-tenant`).

## GetTenantConfigValueAction

_Fonte: `contracts/get-tenant-config-value-action.md`_

# GetTenantConfigValueAction

Risolve un valore di configurazione sovrapponendo la config del tenant a quella di base. Codice: `app/Actions/Config/GetTenantConfigValueAction.php:13-63`.

## Input

- `string $key`: chiave con notazione a punti. Il primo segmento è il gruppo (riga 33).
- `string|int|array|null $_default`: valore passato a `config()` se la chiave manca (riga 56).

## Output

- `float|int|string|array|null`: valore risolto (riga 58-60).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `TENANT-RESOLVE-INV-1` | Chiave vuota o gruppo vuoto lancia `Exception`. | righe 33-36 | `tests/Unit/Actions/Config/ResolveTenantConfigValueActionTest.php` |
| `TENANT-RESOLVE-INV-2` | Il gruppo è fuso con `<tenant>.<gruppo>` e i valori del tenant prevalgono (`array_replace_recursive`). | righe 38-52 | `tests/Unit/Actions/Config/ResolveTenantConfigValueActionTest.php` |
| `TENANT-RESOLVE-INV-3` | Un valore non scalare né array (ad esempio bool o oggetto) lancia `Exception`. | righe 58-62 | nessuno |

## Effetti collaterali

- `Config::set($group, $mergeConf)` (riga 54) modifica la configurazione in memoria dell'intero gruppo per il resto del processo. Non scrive su disco.
- Legge la config di base e quella del tenant, e il nome tenant da `GetTenantNameAction`.

## Errori

- `Exception` generica con messaggio `[riga][classe]` in entrambi i casi di errore.

## ResolveTenantModelClassAction

_Fonte: `contracts/resolve-tenant-model-class-action.md`_

# ResolveTenantModelClassAction

Risolve il FQCN del model da un nome, usando la `morph_map` del tenant e, se manca, la scansione dei moduli abilitati. Codice: `app/Actions/Models/ResolveTenantModelClassAction.php:16-103`.

## Input

- `string $name`: nome del model, al singolare o al plurale. Viene normalizzato con `Str::snake(Str::singular(...))` (riga 22).

## Output

- `class-string` (`string`): FQCN del model.

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `RES-MODEL-CLASS-INV-1` | Il nome è normalizzato al singolare snake_case prima della ricerca. | riga 22 | `tests/Unit/Actions/Models/ResolveTenantModelClassActionTest.php` |
| `RES-MODEL-CLASS-INV-2` | Se `morph_map.<name>` è in config, viene restituito senza scansionare i moduli. | righe 24-27 | `tests/Unit/Actions/Models/ResolveTenantModelClassActionTest.php` |
| `RES-MODEL-CLASS-INV-3` | Se il nome non è in `morph_map`, la scansione dei moduli abilitati trova la classe e la coppia viene persistita nella `morph_map` del tenant. | righe 37-47 | `tests/Unit/Actions/Models/ResolveTenantModelClassActionTest.php` |
| `RES-MODEL-CLASS-INV-4` | Un nome sconosciuto lancia `Exception` e non scrive nulla. | righe 40-42 | `tests/Unit/Actions/Models/ResolveTenantModelClassActionTest.php` |
| `RES-MODEL-CLASS-INV-5` | Un valore in `morph_map` non stringa lancia `Exception`. | righe 30-32 | nessuno |

## Effetti collaterali

Ordine: lettura config (`GetTenantConfigValueAction`), scansio

## ResolveTenantModelInstanceAction

_Fonte: `contracts/resolve-tenant-model-instance-action.md`_

# ResolveTenantModelInstanceAction

Restituisce una istanza nuova del model risolto per nome. Codice: `app/Actions/Models/ResolveTenantModelInstanceAction.php:11-24`.

## Input

- `string $name`: come per `ResolveTenantModelClassAction`.

## Output

- `Model`: istanza nuova della classe risolta, creata con `app()` (righe 17-22).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `RES-MODEL-INST-INV-1` | La classe è quella di `ResolveTenantModelClassAction`, istanziata dal container. | righe 17-19 | `tests/Unit/Actions/Models/ResolveTenantModelInstanceActionTest.php` |
| `RES-MODEL-INST-INV-2` | Il risultato è un `Model`, altrimenti `Assert` lancia. | riga 20 | `tests/Unit/Actions/Models/ResolveTenantModelInstanceActionTest.php` |

## Effetti collaterali

Quelli di `ResolveTenantModelClassAction` (possibile scrittura di `morph_map`). Nessuna scrittura diretta, nessuna query.

## Errori

- Le eccezioni di `ResolveTenantModelClassAction` si propagano.
- `Assert::isInstanceOf` lancia se la classe non è un `Model`.

## Non fa

## GetTenantConfigValueAction - Console Check Debate

_Fonte: `resolve-tenant-config-console-debate.md`_

# GetTenantConfigValueAction - Console Check Debate

**Status**: 🔥 FURIOUS INTERNAL DEBATE
**Issue**: `runningInConsole()` check breaks tenant functionality
**Filosofia**: DRY + KISS + SOLID + Multi-Tenant Zen

---

## 🔴 Il Problema Critico

Nel file `GetTenantConfigValueAction.php` esisteva questo blocco:

```php
if (app()->runningInConsole()) {
    $default = $_default;
    $res = config($key, $default);
    if (is_numeric($res) || \is_string($res) || \is_array($res) || $res === null) {
        /** @var float|int|string|array<mixed>|null $res */
        return $res;
    }

    throw new Exception('['.__LINE__.']['.class_basename(self::class).']');
}
```

**Conseguenza**: Quando l'app gira in console (artisan, queue workers, scheduler), SALTA il merge delle configurazioni tenant e ritorna solo la config globale.

---

## ⚔️ IL DIBATTITO FURIOSO


---

## Fonte: `docs/wiki/topics/roadmap.md`

---
title: "Topic roadmap"
type: digest
status: active
qmd: "digest ceiling 100 roadmap"
---

# Topic roadmap

Sintesi automatica di 3 documenti (chiave `roadmap`).

## roadmap

_Fonte: `development/roadmap.md`_



## Tenant Module Roadmap (2025 Q4)

_Fonte: `roadmap/roadmap.md`_

# Tenant Module Roadmap (2025 Q4)

## Vision & Scope
- Multi-tenant foundation integrated with User, UI, CMS, and Xot.

## Key Outcomes
- Contracts for tenancy stable (teams/tenants)
- 0 PHPStan errors

## Milestones
- [ ] Verify `HasTenants` implementations across modules
- [ ] Ensure BelongsTo/BelongsToMany signatures match contracts
- [ ] Seeders/factories for tenant scenarios

## Acceptance Criteria
- Tenancy works in tests (policies, scoping)

## 🎯 TENANT MODULE - ROADMAP 2025

_Fonte: `roadmap.md`_

# 🎯 TENANT MODULE - ROADMAP 2025

**Modulo**: Tenant ([Description])  
**Status**: 0% COMPLETATO  
**Priority**: LOW  
**PHPStan**: 🚧 Level 0 (N/A errori)  
**Filament**: 🚧 4.x Compatibile  

---

## 🎯 MODULE OVERVIEW

Il modulo **Tenant** [descrizione del modulo].

### 🏗️ Architettura Modulo
```
Tenant Module
├── 🏛️ Core Features
│   ├── [Feature 1]
│   ├── [Feature 2]
│   └── [Feature 3]
│
├── 🔧 Services
│   ├── [Service 1]
│   ├── [Service 2]
│   └── [Service 3]
│
└── 🛠️ Utilities
    ├── [Utility 1]
    ├── [Utility 2]


---

## Fonte: `docs/wiki/topics/runninginconsole-check.md`

---
title: "Topic runninginconsole-check"
type: digest
status: active
qmd: "digest ceiling 100 runninginconsole-check"
---

# Topic runninginconsole-check

Sintesi automatica di 4 documenti (chiave `runninginconsole-check`).

## Decisione: Rimozione runningInConsole Check in GetTenantConfigValueAction

_Fonte: `runninginconsole-check-decision.md`_

# Decisione: Rimozione runningInConsole Check in GetTenantConfigValueAction

**Data**: 2025-01-22
**Metodologia**: Super Mucca - La Litigata Interna
**File**: `app/Actions/Config/GetTenantConfigValueAction.php`

---

## 🧠 La Litigata Interna

### Contesto
L'utente ha dovuto commentare il blocco `runningInConsole()` perché rompeva tutto il funzionamento. Devo capire perché quel blocco esisteva, perché rompeva, e trovare una soluzione migliore.

### Le Voci in Dibattito

#### 🗣️ Voce A - Pragmatica (Mantieni Commentato)
> "Il blocco è già commentato e funziona. Lasciamo così. Se funziona, non toccarlo."

**Argomenti a favore**:
- ✅ Funziona attualmente
- ✅ Zero rischio di rompere
- ✅ Veloce (non fare nulla)

**Argomenti contro**:
- ❌ Codice morto commentato (code smell)
- ❌ Non rispetta metodologia Super Mucca (capire e documentare)
- ❌ Non risolve il problema root
- ❌ Non crea memoria del sistema

---

## Decisione: Rimozione runningInConsole Check in GetTenantConfigValueAction

_Fonte: `runninginconsole-check-ision.md`_

# Decisione: Rimozione runningInConsole Check in GetTenantConfigValueAction

**Metodologia**: Super Mucca - La Litigata Interna
**File**: `app/Actions/Config/GetTenantConfigValueAction.php`

---

## 🧠 La Litigata Interna

### Contesto
L'utente ha dovuto commentare il blocco `runningInConsole()` perché rompeva tutto il funzionamento. Devo capire perché quel blocco esisteva, perché rompeva, e trovare una soluzione migliore.

### Le Voci in Dibattito

#### 🗣️ Voce A - Pragmatica (Mantieni Commentato)
> "Il blocco è già commentato e funziona. Lasciamo così. Se funziona, non toccarlo."

**Argomenti a favore**:
- ✅ Funziona attualmente
- ✅ Zero rischio di rompere
- ✅ Veloce (non fare nulla)

**Argomenti contro**:
- ❌ Codice morto commentato (code smell)
- ❌ Non rispetta metodologia Super Mucca (capire e documentare)
- ❌ Non risolve il problema root
- ❌ Non crea memoria del sistema

---

## Rimozione runningInConsole Check - Riepilogo

_Fonte: `runninginconsole-check-removal-summary.md`_

# Rimozione runningInConsole Check - Riepilogo

**Data**: 2025-01-22
**File**: `app/Actions/Config/GetTenantConfigValueAction.php`
**Status**: ✅ Completato

---

## 🎯 Problema

Il blocco `runningInConsole()` era stato commentato dall'utente perché rompeva tutto il funzionamento.

### Codice Commentato

```php
/*
if (app()->runningInConsole()) {
    $default = $_default;
    $res = config($key, $default);
    // ... return senza merge tenant
}
*/
```

---

## 🔍 Analisi

### Perché Esisteva

## Rimozione runningInConsole Check - Riepilogo

_Fonte: `runninginconsole-check-removal-sumy.md`_

# Rimozione runningInConsole Check - Riepilogo

**File**: `app/Actions/Config/GetTenantConfigValueAction.php`
**Status**: ✅ Completato

---

## 🎯 Problema

Il blocco `runningInConsole()` era stato commentato dall'utente perché rompeva tutto il funzionamento.

### Codice Commentato

```php
/*
if (app()->runningInConsole()) {
    $default = $_default;
    $res = config($key, $default);
    // ... return senza merge tenant
}
*/
```

---

## 🔍 Analisi

### Perché Esisteva

**Ipotesi**: Il blocco esisteva per:


---

## Fonte: `docs/wiki/topics/sushi-to.md`

---
title: "Topic sushi-to"
type: digest
status: active
qmd: "digest ceiling 100 sushi-to"
---

# Topic sushi-to

Sintesi automatica di 10 documenti (chiave `sushi-to`).

## Tenant Module - SushiToJson Traits Fix Plan

_Fonte: `sushi-to-json-fix-plan.md`_

# Tenant Module - SushiToJson Traits Fix Plan

## Problem Analysis

The `SushiToJson` and `SushiToJsons` traits in the Tenant module are calling undefined methods on models that use these traits. This is causing **90+ PHPStan errors** (65% of all remaining errors).

## Root Cause

The traits define methods that expect to be implemented by the using models, but the models don't implement them:

```php
// Tenant/app/Models/Traits/SushiToJson.php
// Lines 237-324: Calls to undefined methods
$this->getJsonFile();
$this->loadExistingData();
$this->saveToJson();
$this->authId();
$this->ensureDirectoryExists();
$this->findRowIndexById();
```

## Affected Models

### Models Using SushiToJson Trait
1. `Modules\Tenant\Models\TestSushiModel`
2. `Modules\Xot\Models\InformationSchemaTable`
3. `Modules\Geo\Models\Comune`

### Models Using SushiToJsons Trait
1. `Modules\Cms\Models\Attachment`

## SushiToJson/SushiToJsons PHPStan Level 10 Fixes

_Fonte: `sushi-to-json-phpstan-fixes.md`_

# SushiToJson/SushiToJsons PHPStan Level 10 Fixes

## Problem Overview
PHPStan Level 10 cannot discover methods defined in traits when they are called from within the trait itself or from model callbacks.

## Root Cause
PHPStan analyzes static code patterns but cannot dynamically resolve trait method calls that happen:
1. Within the trait itself (SushiToJson calling its own methods)
2. In trait boot callbacks (creating, updating, deleting)
3. In model methods that use trait methods

## Solution: Contratti (Interfacce)

Per risolvere i `method.notFound` nelle closure di boot, i modelli implementano interfacce dedicate e i trait usano type narrowing con `Model&Contract`:

### SushiToJsonContract
Interfaccia in `Modules/Tenant/app/Contracts/SushiToJsonContract.php` con metodi: getJsonFile, loadExistingData, authId, ensureDirectoryExists, saveToJson, findRowIndexById.

Modelli che implementano: Page, Comune, TestSushiModel, InformationSchemaTable.

### SushiToJsonsContract
Interfaccia in `Modules/Tenant/app/Contracts/SushiToJsonsContract.php` con metodo getJsonFile.

Modelli che implementano: Attachment, Menu, PageContent, Section, BaseModelJsons.

### Pattern nei trait
```php
if (! $model instanceof Model || ! $model instanceof SushiToJsonContract) {
    throw new InvalidArgumentException('Model must implement '.SushiToJsonContract::class);
}

## sushi-to-json-trait-analysis

_Fonte: `sushi-to-json-trait-analysis.md`_



## sushi-to-csv

_Fonte: `traits/sushi-to-csv.md`_



## sushi-to-json-completion-summary

_Fonte: `traits/sushi-to-json-completion-summary.md`_



## sushi-to-json-completion-sumy

_Fonte: `traits/sushi-to-json-completion-sumy.md`_



## sushi-to-json-implementation-plan

_Fonte: `traits/sushi-to-json-implementation-plan.md`_



## sushi-to-json-plan

_Fonte: `traits/sushi-to-json-plan.md`_



## sushi-to-json-testing-plan

_Fonte: `traits/sushi-to-json-testing-plan.md`_



## sushi-to-jsons

_Fonte: `traits/sushi-to-jsons.md`_


---

## Fonte: `docs/wiki/topics/tenant-config.md`

---
title: "Topic tenant-config"
type: digest
status: active
qmd: "digest ceiling 100 tenant-config"
---

# Topic tenant-config

Sintesi automatica di 4 documenti (chiave `tenant-config`).

## Tenant — risoluzione della configurazione

_Fonte: `bmad/architecture/tenant-config-resolution.md`_

# Tenant — risoluzione della configurazione

> **SUMMARY** — Il provider `TenantServiceProvider` è l'unico punto del modulo che decide
> connessione DB di default e morph map. Tutte le decisioni passano dai resolver in
> `app/Services/Config/Resolvers/`; nessuna decisione è hardcoded nel provider.

## Flusso di boot

1. `TenantServiceProvider::registerDB()` (riga 61) risolve la connessione di default.
2. `loadTenantDatabaseConfig()` (riga 117) legge la chiave `database` con
   `GetTenantConfigValueAction` e la filtra con `FilterConfigStringKeysAction`.
3. `mergeModuleConnections()` (riga 138) produce la configurazione di connessione finale.
4. `registerMorphMap()` (riga 51) legge la chiave `morph_map`, la filtra e chiama
   `Relation::morphMap(self::buildMorphMap(...))`.
5. `mergeConfigs()` (riga 83) itera `GetTenantConfigNamesAction` e carica ogni config con
   `GetTenantConfigValueAction`.

## Registry dei resolver

`app/Services/Config/ConfigResolverRegistry.php`:

| Simbolo | Ruolo |
|---------|-------|
| `register(ConfigResolverInterface $resolver): self` | registra un resolver |
| `findResolver(string $key): ConfigResolverInterface` | trova il resolver per chiave |

Implementazioni in `app/Services/Config/Resolvers/`:

| Resolver | Path |

## Epic 5.249 — Tenant: risoluzione config, morph map e isolamento DB verificabili

_Fonte: `bmad/epics/tenant-config-resolution.md`_

# Epic 5.249 — Tenant: risoluzione config, morph map e isolamento DB verificabili

> **SUMMARY** — Epic di completamento del modulo `Tenant`: rendere la catena
> config → resolver → connessione DB → morph map interamente tracciata a file e simboli,
> e chiudere il buco sulla provenienza della tabella `tenants`.

## Perche ora

Il provider `app/Providers/TenantServiceProvider.php` concentra le decisioni piu delicate del
modulo (connessione di default, morph map, merge config) ma non esiste un documento che le
rappresenti; inoltre `app/Models/Tenant.php` ha factory e seeder (`database/factories/TenantFactory.php`,
`database/seeders/TenantSeeder.php`) senza alcuna migrazione della tabella `tenants` nel modulo.

## Scope

In scope:
- documentazione della catena di risoluzione config e morph map;
- test mirati sulle azioni `app/Actions/Config/`;
- chiarimento della provenienza della tabella `tenants`;
- rimozione/copertura del metodo vuoto `TenantService::execute()` (`app/Services/TenantService.php`).

Out of scope:
- modifiche a `app/Providers/` di altri moduli;
- introduzione di un nuovo meccanismo di isolamento (RLS, schema per tenant);
- package Filament e stringhe hardcoded nelle label.

## Acceptance criteria

| # | AC | Verifica |

## Tenant Config Path Philosophy - THE FURIOUS DEBATE

_Fonte: `tenant-config-path-philosophy-debate.md`_

# Tenant Config Path Philosophy - THE FURIOUS DEBATE

**Status**: 🔥 FURIOUS INTERNAL DEBATE
**Issue**: Quale è la struttura path CORRETTA per i config tenant?
**Filosofia**: DRY + KISS + SOLID + Domain-Driven Design

---

## 🔴 IL PROBLEMA CRITICO

Esistono DUE strutture directory per config tenant:

1. **Pattern A**: `config/<nome progetto>.local/` (tenant.environment)
2. **Pattern B**: `config/local/<nome progetto>/` (environment/tenant)

**Quale è CORRETTO e PERCHÉ?**

---

## ⚔️ IL DIBATTITO FURIOSO

### 👹 VOCE A: "Tenant.Environment Pattern"

**Argomento**: `config/<nome progetto>.local/` è più leggibile

**Reasoning**:
> "Il tenant è l'entità PRINCIPALE! <nome progetto>.local è il dominio completo.
> Mettere il tenant prima significa: questo è IL SITO <nome progetto>.local,
> non 'local con sotto <nome progetto>'. È più intuitivo!"

## Ripristino config tenant — incidente 2026-07-01

_Fonte: `wiki/concepts/tenant-config-restoration-incident.md`_

# Ripristino config tenant — incidente 2026-07-01

## Cosa è successo

Commit `8a3fdd530` ha rimosso gli alberi config per dominio in `laravel/config/`:
`com/geekpiu`, `eu/progetto corrente`, `net/futurely`, `localhost`, file in `local/forecast/`.

Classificazione errata: «obsolete» durante cleanup ponytail.

## Perché sono necessari

`GetTenantNameAction` risolve il path `config/{tenant}/` da hostname invertito.
`GetTenantFilePathAction` e `TenantService::config()` leggono file da lì.

Senza questi file il tenant non ha override DB, moduli, metatag, contenuti Orbit.

## Ripristino

Commit `6b83dfdb2` — contenuto identico a pre-delete (`git diff 8a3fdd530^..HEAD` su `laravel/config/` = 0 righe di contenuto).

## Prevenzione

```bash
bash bashscripts/tools/guard-tenant-config-delete.sh
bash bashscripts/tools/audit-tenant-config-inventory.sh
```

Hub progetto: [tenant-config-directory-sacred.md](../../../../../../docs/wiki/concepts/tenant-config-directory-sacred.md)


---

## Fonte: `docs/wiki/topics/xra.md`

---
title: "Topic xra"
type: digest
status: active
qmd: "digest ceiling 100 xra"
---

# Topic xra

Sintesi automatica di 3 documenti (chiave `xra`).

## Versione HEAD

_Fonte: `it/config/xra.md`_

<?php

declare(strict_types=1);

return [
    'adm_home' => '01',
    'enable_ads' => '1',
    'main_module' => 'Ptv',
    'primary_lang' => 'it',
    'pub_theme' => 'One',
    'search_action' => 'it/search',
    'show_trans_key' => false,
    'disable_admin_dynamic_route' => true,
    'disable_frontend_dynamic_route' => true,
    'register_adm_theme' => false,
    'register_pub_theme' => false,
    'forcessl' => false,
### Versione HEAD

];
## Collegamenti tra versioni di xra.md
* [xra.md](../../../xot/docs/install/xra.md)
* [xra.md](../../../tenant/docs/it/xra.md)
* [xra.md](../../../tenant/docs/it/config/xra.md)

### Versione Incoming

];

---

## Il file xra.php {#il-file-xra}

_Fonte: `it/xra.md`_

# Il file xra.php {#il-file-xra}

Il file xra è uno dei file fondamentali. Ogni configurazione ne deve avere uno.

Esempio:

```php
return [
    'adm_theme' => 'AdminLTE',
    'main_module' => 'Blog',
    'primary_lang' => 'it',
    'pub_theme' => 'DirectoryBs5',
];
```
il parametro **main_module** determina quale sia il modulo principale che il progetto utilizza.

Il parametro **adm_theme** determina quale tra i temi installati nella base, nella cartella laravel/Themes, viene utilizzata per il backand/amministrazione.

Il parametro **pub_theme** determina quale tra i temi installati nella base, viene utilizzata per il frontend.

Il parametro **primary_lang** determina la lingua di default utilizzata nel progetto.

### Parametro home {#parametro-home}

Un altro parametro che si può inserire nel file xra.php è **'home'**:

```php
return [
    // ...

## xra

_Fonte: `xra.md`_
