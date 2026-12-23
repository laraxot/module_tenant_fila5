---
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
