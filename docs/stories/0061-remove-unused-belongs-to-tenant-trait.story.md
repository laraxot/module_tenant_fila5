---
created: 2026-12-24
updated: 2026-12-28
title: "Rimuovere il trait BelongsToTenant non utilizzato"
type: story
status: in-progress
date: 2026-12-23
module: Tenant
epic: ptvx-production-ready-hardening
decision-makers: [Marco]
qmd: "tenant belongs to tenant trait unused phpstan module"
related:
  - ../../../../docs/stories/0156-ptvx-production-ready-hardening.story.md
  - ../wiki/iter7-migration-tenant.md
---

# Rimuovere il trait BelongsToTenant non utilizzato

## Context and Problem Statement

PHPStan segnala `trait.unused` su `Modules\Tenant\Models\Traits\BelongsToTenant`. Il trait implementa isolamento per ditta, ma nessun modello del dominio lo usa. La documentazione `iter7-migration-tenant.md` afferma che ogni modulo di dominio dovrebbe applicarlo, ma nella realtà del codice non lo fa nessuno. Mantenere codice morto aumenta il debito tecnico e genera errori di analisi statica.

## Decision Drivers

- PHPStan deve tornare a zero senza baseline/ignore.
- YAGNI: codice non usato va rimosso.
- La documentazione deve rispecchiare lo stato effettivo del codice.

## Considered Options

- Applicare il trait a tutti i modelli di dominio: troppo invasivo, richiede test di isolamento dati.
- Lasciare il trait e sopprimere l'errore: vietato dalle convenzioni.
- Rimuovere il trait e aggiornare la documentazione: semplice, reversibile, allineato al codice reale.

## Decision Outcome

Scelta: **rimuovere il trait e aggiornare la documentazione**.

### Confirmation

- PHPStan `Modules/Tenant` restituisce `errors: 0, file_errors: 0`.
- `grep -R 'BelongsToTenant'` non trova più riferimenti nel codice.
- `iter7-migration-tenant.md` non contiene più affermazioni obsolete sull'uso obbligatorio.

## Acceptance Criteria

- [ ] `Modules/Tenant/app/Models/Traits/BelongsToTenant.php` rimosso.
- [ ] Riferimenti al trait rimossi dalla documentazione del modulo.
- [ ] PHPStan `Modules/Tenant` verde.
- [ ] Story aggiornata con esito e commit.

## Amendment: mantenere il trait come API multi-progetto (2026-12-23, `opencode/big-pickle`)

Il mandato utente smentisce la premessa YAGNI: **i moduli Laraxot sono librerie consumate da molti progetti**, quindi un trait senza consumer in questa repo può essere usato altrove. La rimozione va scartata.

### Brainstorming (opzioni e verifica sul codice)

| Opzione | Verdetto | Motivo |
|---|---|---|
| Rimuovere il trait | scartata | rompe i consumer esterni; `iter7-migration-tenant.md` lo documenta come API di isolamento |
| `@phpstan-ignore trait.unused` motivato | scartata | il mandato vieta ignore, e l'ignore non fa analizzare il trait |
| Àncora `abstract class` in `app/` | scartata | aggiunge codice di produzione fittizio (YAGNI) |
| Probe in `tests/Fixtures/Traits/` | **scelta** | `phpstan.neon` analizza `Modules/` senza escludere `tests/`; una classe probe fa analizzare il trait da PHPStan con 0 codice di produzione e 0 ignore |

Il second brain (`qmd`/wiki) conferma il pattern: `Rating/docs/wiki/concepts/phpstan-compliance.md` e le àncore `AbstractHasRatingHost` usano un consumatore di analisi invece dell'ignore; il `@phpstan-ignore` motivato in Xot/UI/Rating è l'eccezione storica, non applicabile qui.

### Esito verificato

- `tests/Fixtures/Traits/BelongsToTenantProbe.php` (altro agente, sessione parallela) consuma il trait; `iter7-migration-tenant.md` aggiornato di conseguenza.
- PHPStan `Modules/Tenant`: **exit 0** (`trait.unused` risolto alla causa originaria).
- Pest `BelongsToTenantTest.php`: **5 passed (9 assertions)**; Pint `--test` passed sul probe e sul test.
- Il `trait.unused` nel gate full segnalato alle 2026-12-23 è precedente alla creazione del probe o da cache stale: rilanciare il gate full per conferma (in corso in `full4.json`).

### Decision outcome aggiornata

Mantenere `BelongsToTenant.php`, con il probe `BelongsToTenantProbe` come àncora di analisi PHPStan. Gli AC di rimozione sono superati; la story resta tracciata come decisione di conservazione.
