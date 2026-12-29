---
created: 2026-12-24
updated: 2026-12-28
title: "BelongsToTenant resta: un trait condiviso ha un consumatore nei test"
type: story
status: review
date: 2026-12-23
module: Tenant
epic: ptvx-production-ready-hardening
decision-makers: [Marco]
supersedes: 0061-remove-unused-belongs-to-tenant-trait.story.md
qmd: "tenant BelongsToTenant trait.unused moduli condivisi altri progetti consumatore test isolamento ditta TenantContext"
related:
  - 0061-remove-unused-belongs-to-tenant-trait.story.md
  - ../wiki/iter7-migration-tenant.md
---

# BelongsToTenant resta: un trait condiviso ha un consumatore nei test

## Context and Problem Statement

PHPStan segnala `trait.unused` su `BelongsToTenant`. La story 0061 decideva di cancellarlo perche' qui nessun modello lo usa. Il modulo
Tenant pero' e' condiviso da molti progetti: come si torna a zero errori senza togliere codice che altrove serve?

## Decision Drivers

- Decisione dell'utente (2026-12-23): non usato in questo progetto non vuol dire non usato.
- Niente baseline, ignore o esclusioni.
- Il trait separa i dati di una ditta da quelli delle altre: un guasto silenzioso li mostrerebbe a chi non deve vederli.

## Considered Options

- Consumatore nei test del modulo, con prove di comportamento
- Cancellare il trait (story 0061)
- `@phpstan-ignore trait.unused`
- Applicarlo ai modelli di questo progetto

## Decision Outcome

Chosen option: "Consumatore nei test del modulo", because PHPStan analizza il trait davvero e il suo contratto resta provato ovunque arrivi
il modulo. Supera la 0061, che va chiusa senza eseguirla.

### Consequences

- Good, because se qualcuno cancella il trait, un test fallisce.
- Neutral, because in questo progetto nessun modello di dominio e' isolato per ditta: non cambia nulla in produzione.
- Bad, because il contratto ha un limite aperto, sotto.

### Confirmation

- `tests/Unit/Traits/BelongsToTenantTest.php`: 5 passed, su SQLite in memoria (lettura, scrittura, modifica e cancellazione, uscita
  esplicita dal perimetro, relazione).
- PHPStan `Modules/Tenant`: vedi checkpoint in `docs/stories/0150-phpstan-sync-agenti.md`.
- Usi cercati in ptvx, quaeris e fixcity, gli unici progetti su questa macchina: nessuno. Non dimostra che non ce ne siano altrove.

## Residui

- [ ] `TenantContext` accetta solo `int`, ma `Tenant` ha id UUID e `tenant_user.tenant_id` e' una stringa: con questi tenant il contesto non
      si puo' impostare. `tenant_feature_settings` e `guest_access_links` hanno invece `tenant_id` intero. Serve una decisione sul tipo.
- [ ] Senza contesto il trait non filtra: e' voluto (console, code), ma nessun middleware lo imposta ancora.
