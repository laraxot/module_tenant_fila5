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
