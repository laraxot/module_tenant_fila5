---
created: 2026-12-22
updated: 2026-12-28
title: "Togliere l'alias ResolveTenantConfigValueAction"
type: story
status: review
date: 2026-12-22
module: Tenant
related:
  - ../../../../Xot/docs/stories/4105-gemelli-resolve-tornati-accanto-ai-get.story.md
  - ../contracts/get-tenant-config-value-action.md
qmd: "bmad story tenant ResolveTenantConfigValueAction alias GetTenantConfigValueAction"
---

# Togliere l'alias ResolveTenantConfigValueAction

## Context and Problem Statement

`GetTenantConfigValueAction` legge la config con overlay del tenant. `ResolveTenantConfigValueAction` delega soltanto a quella classe. Nessun file PHP di produzione importa l'alias. Si può togliere il secondo nome?

## Decision Drivers

- ADR Xot 0016 vieta anche l'alias, perché resta un ingresso col nome vietato.
- Il test esistente copre `GetTenantConfigValueAction`.

## Considered Options

- Lasciare l'alias per compatibilità.
- Cancellare l'alias.

## Decision Outcome

Chosen option: "cancellare l'alias", because non ha chiamanti e la sola implementazione è il `Get*`.

### Consequences

- Good, because la config tenant ha un solo nome di Action.
- Bad, because un chiamante esterno al repo che usasse ancora l'alias si romperebbe; in questo checkout non ce ne sono.

### Confirmation

- `rg ResolveTenantConfigValueAction laravel --glob '*.php'` vuoto dopo la cancellazione

## Acceptance Criteria

- [x] Assente `ResolveTenantConfigValueAction.php`
- [x] Sprint key aggiornata

## Esito

- Rimosso l'alias `ResolveTenantConfigValueAction`. Nessun PHP di produzione lo citava.
- Guardia naming verde nella story Xot 4105.
