---
tags: [documentation]
qmd: "7.1.phpstan sushi boundaries.story"
issues: []
discussions: []
title: "Tenant: boundary Sushi PHPStan"
type: story
module: Tenant
epic: 7
story_id: "7.1-TENANT"
slug: phpstan-sushi-boundaries
status: in-progress
created: 2026-08-24
updated: 2026-08-24
repository: laraxot/module_tenant_fila5
github_issue: null
github_discussion: null
---
# Story 7.1-TENANT — Boundary Sushi PHPStan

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

## Story

Come maintainer Tenant, voglio tipizzare i trait Sushi e aggiornare League CSV, affinché consumer come Sigma ricevano contratti stabili.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. PHPStan su `Modules/Tenant` termina con zero errori.
2. SushiToCsv/Json/Jsons/PhpArray e GetTenantConfigNamesAction dichiarano shape e generici concreti.
3. Le API League CSV deprecate sono sostituite senza cambiare dati o ordine delle righe.
4. Le diagnostiche in consuming context Sigma sono risolte nel trait owner e non duplicate nel consumer.
5. Nessun ignore, config, baseline, Service nuovo o `mixed` evitabile è introdotto.

## Tasks / Subtasks

- [x] Catturare baseline deduplicando declaration/consuming context (AC: #1, #4)
- [x] Tipizzare trait e Action; migrare League CSV (AC: #2, #3)
- [x] Verificare consumer Sigma senza modificarlo (AC: #4)
- [ ] Aggiornare `sushi-traits-phpstan-fixes.md` e rieseguire PHPStan (AC: #1, #5)

## Dev Notes

<!-- LOCKED. External dev tools must not edit Dev Notes. -->

- Le diagnostiche trait vanno deduplicate per dichiarazione e contesto. [Source: docs/chat/phpstan-modules-regression-campaign.md#convergenza-del-confronto-tra-agenti]
- Owner del fix è Tenant anche quando PHPStan mostra Sigma come consuming context. [Source: bmad-output/architecture.md#adr-005-coordinamento-multi-agente-e-lock]
- Riutilizzare trait/Queueable Action; niente Services. [Source: AGENTS.md#best-practices---spatie-queueable-actions-vs-services]

## Testing

<!-- LOCKED. External dev tools must not edit Testing. -->

- PHPStan Tenant e controllo mirato del consuming context Sigma.
- Fixture CSV/JSON: vuoto, header, null, numeri/stringhe e file non leggibile.
- Confronto deterministico delle righe prima/dopo API League CSV.

## Dependency Maps

- Blocked by: nessuna
- Blocks: story Sigma consumer; gate globale Xot 5.23

## Owned File/Module Scope

- `laravel/Modules/Tenant/app/Models/Traits/SushiTo{Csv,Json,Jsons,PhpArray}.php`
- `laravel/Modules/Tenant/app/Actions/Config/GetTenantConfigNamesAction.php`
- `laravel/Modules/Tenant/tests/Unit/DomainModelTest.php`
- `laravel/Modules/Tenant/docs/sushi-traits-phpstan-fixes.md`

## Learnings from Previous Stories

Correggere il trait una volta evita fix divergenti in ogni modello consumer.

## Dev Agent Record

### Implementation

- Corretto il root cause `property.notFound` nel trait owner `SushiToCsv`: le
  colonne dinamiche dei lifecycle Eloquent passano ora da `setAttribute()`.
- Integrate e preservate le modifiche condivise già presenti negli altri trait e
  nell'Action; `SushiToJsons.php` aveva un lock vivo e non è stato modificato.
- Confermata la migrazione League CSV a `Reader::from()` / `Writer::from()` senza
  variazioni di header, ordine o modalità di apertura.
- Aggiornato il second brain con il boundary Eloquent e i gate owner/consumer.

### Verification (2026-08-24)

- Baseline Tenant: 53 errori; dopo il fix owner: 40, tutti in test fuori owned scope.
- PHPStan sui sei file owned: PASS, zero errori.
- PHPStan su `Modules/Sigma/app/Models/WebService.php`: PASS, zero errori, senza
  modificare Sigma.
- `php -l` su tutti i file PHP owned: PASS.
- Pest `DomainModelTest`: 2 PASS (4 asserzioni).
- Pest mirato CSV su `TenantCoverageBoostTest` e `TenantStatementCoverageTest`:
  2 PASS (16 asserzioni).
- PHPMD: BLOCKED prima dell'analisi per incompatibilità tra la firma
  `PdependExtension::load()` e Symfony DependencyInjection.
- PHP Insights: binario non disponibile in `vendor/bin`.
- `graphify update .`: tentato con timeout controllato; non ha acquisito entro 20s
  il lock condiviso già presente, quindi nessun lock è stato rimosso o rubato.

### Handoff Status

La story resta `in-progress`: AC #2-#5 sono soddisfatti nello scope e il consumer
Sigma è verde; AC #1 è bloccato da 40 diagnostiche in test non posseduti. Servono
story follow-up per `SaveTenantConfigActionTest`, fixture Sushi JSON, test Mockery e
i tre test coverage Tenant, senza allargare questa ownership.

### File List

- `Modules/Tenant/app/Models/Traits/SushiToCsv.php`
- `Modules/Tenant/docs/sushi-traits-phpstan-fixes.md`
- `Modules/Tenant/docs/stories/7.1.phpstan-sushi-boundaries.story.md`


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

- Baseline Tenant: 53 errori; dopo il fix owner: 40, tutti in test fuori owned scope.
- PHPStan sui sei file owned: PASS, zero errori.
- PHPStan su `Modules/Sigma/app/Models/WebService.php`: PASS, zero errori, senza
  modificare Sigma.
- `php -l` su tutti i file PHP owned: PASS.
- Pest `DomainModelTest`: 2 PASS (4 asserzioni).
- Pest mirato CSV su `TenantCoverageBoostTest` e `TenantStatementCoverageTest`:
  2 PASS (16 asserzioni).
- PHPMD: BLOCKED prima dell'analisi per incompatibilità tra la firma
  `PdependExtension::load()` e Symfony DependencyInjection.
- PHP Insights: binario non disponibile in `vendor/bin`.
- `graphify update .`: tentato con timeout controllato; non ha acquisito entro 20s
  il lock condiviso già presente, quindi nessun lock è stato rimosso o rubato.

## Esito della lane PHPStan, param senza tipo nativo (4 segnalazioni)

Il run su `Modules` intero ha segnalato `typeCoverage.paramTypeCoverage` su quattro parametri:

| Punto | Scopo | Tipo scelto | Perche' |
|---|---|---|---|
| `app/Models/Traits/SushiToJson.php`, closure `creating`, `updating`, `deleting` in `bootSushiToJson()` | sincronizzano il file JSON del tenant con il record Eloquent in scrittura | `function (self $model)` | In un trait `self` e' la classe che lo usa, cioe' l'oggetto su cui Eloquent spara l'evento (`eloquent.creating: <static::class>` passa `$this`). Le closure chiamano su `$model` metodi del trait (`getJsonFile()`, `loadExistingData()`, `saveToJson()`, `authId()`), che `Model` non ha. |
| `tests/TestCase.php`, `getPackageProviders($app)` | elenca i provider del modulo per l'harness | `Application $app` (contratto `Illuminate\Contracts\Foundation\Application`, gia' importato) | La classe base e' `Illuminate\Foundation\Testing\TestCase` e non Orchestra: il metodo non ridefinisce nulla e nessuno lo chiama. Il contratto e' piu' largo di `Illuminate\Foundation\Application` usato da `XotBaseTestCase`, quindi resta compatibile (controvarianza) se il TestCase passasse a quella base. |

Le tre closure erano gia' ancorate con un `@var static` inline su una variabile d'appoggio `$modelWithTrait`. Il tipo
nativo sul parametro la rende superflua: alias e `@var` sono stati tolti e il corpo usa `$model`. Comportamento invariato.
I trait gemelli `SushiToCsv` e `SushiToJsons` tipizzano `Model $model` e poi `Assert::isInstanceOf($model, self::class)`:
stesso effetto, due forme diverse nello stesso modulo (vedi osservazioni di ridondanza nel resoconto della lane).

Verifica:

- `php -l`, Pint: ok sui due file.
- `phpstan analyse` su trait, `TestCase.php`, `BaseModelJson`, `TestSushiModel` e i due fixture Sushi, neon privato: exit 0, `[OK] No errors`.
- Pest sui 7 file di test che toccano il trait: 27 passati e 52 falliti **prima e dopo**, elenco dei test identico. Tutti i
  rossi sono `LogicException: Model::bootIfNotBooted may not be called on model [...TestSushiModel] while it is being booted`:
  `Sushi::bootSushi()` (calebporzio/sushi 2.5.4) fa `new static` durante il boot e Laravel 13 lo vieta. E' un guasto di
  ambiente preesistente, non legato a questa lane, ma significa che nessun test esistente esercita le tre closure.
- Verifica di sostituzione: script fuori repo che registra `bootSushiToJson()` su `TestSushiModel`, crea l'istanza con
  `newInstanceWithoutConstructor()` (senza boot) e spara `eloquent.creating|updating|deleting`: le tre closure accettano
  l'oggetto senza `TypeError`.
- `typeCoverage.paramTypeCoverage` si vede solo nel run `Modules` intero: lo esegue il coordinatore.
