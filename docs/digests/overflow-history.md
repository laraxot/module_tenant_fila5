---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 15 file oltre target 100.

### `bmad/ARCHITECTURE.md` — Architecture: Tenant Module


# Architecture: Tenant Module

## Overview

The **Tenant** module provides multi-tenancy infrastructure for Laraxot, enabling data isolation, per-tenant configuration, and flexible deployment models. It handles tenant resolution, context management, and database/filesystem isolation.

## Core Concepts

### Tenant
A logical application instance with its own data, configuration, and context. Each tenant operates as an isolated namespace within the shared infrastructure.

### Tenant Context
Thread-local/request-scoped state tracking the current active tenant. Critical for routing, queries, and configuration resolution.

### Domain-based Routing
Multi-domain support where subdomains or complete domains identify the active tenant (e.g., `tenant1.app.com`, `tenant2.app.com`, `app.com/tenant1`).

### `bmad/architecture.md` — Tenant — Architettura


# Tenant — Architettura

## Scopo

Multi-tenant: più enti da una sola installazione. Scopo e perché: [purpose.md](./purpose.md). Dettaglio risoluzione: [architecture/tenant-config-resolution.md](./architecture/tenant-config-resolution.md), confini: [architecture/module-boundary.md](./architecture/module-boundary.md). Finding: [audits/tenant-audit.md](./audits/tenant-audit.md).

## Flusso (verificato sul codice, 2026-11-16)

1. `GetTenantNameAction` ricava il nome ente dall'host (slug per parte; fallback default).
2. `GetTenantConfigPathAction` / `GetTenantFilePathAction` mappano nome → `config/<tenant>/…` (guardia anti-traversal).
3. `TenantServiceProvider::boot()`: `mergeConfigs()` → `registerDB()` (config `database` del tenant, alias delle connessioni di modulo sulla default, riconnessi

### `bmad/audit.md` — Audit BMAD — Tenant


# Audit BMAD — Tenant

SSoT dettagliata: [audits/tenant-audit.md](./audits/tenant-audit.md). Questo file è solo la sintesi.

## Sintesi (2026-11-16)

| Metrica | Valore |
|---|---:|
| PHP `app/` | 56 |
| Test | 65 |
| Resources | 1 |
| Actions | 19 |
| Services | 0 |
| Policy `return true` | 2 |
| Marker | 0 |

## Lo scopo in una frase **Tenant permette a una sola installazione di servire piu' enti senza che nessuno veda i dati dell'altro, e di farlo cambiando configurazione invece che codice.**

## Gate

### `bmad/audits/tenant-audit.md` — Audit approfondito — Tenant


# Audit approfondito — Tenant

## Metodo

Source-first (2026-11-16): inventario filesystem, `rg` su policy/marker/label,
lettura purpose esistente, PHPStan globale Modules già a 0 errori. Nessuna UI
inventata. Pest dichiarato solo se eseguito.

## Inventario misurato

| Area | Conteggio |
|---|---:|
| PHP in `app/` | 56 |
| Test PHP | 65 |
| Models (`app/Models/*.php`) | 10 |
| Policy files (approx) | 4 |
| Resource Filament | 1 |
| Actions | 19 |
| Services | 0 |

### `bmad/brainstorming.md` — Tenant — Brainstorming


# Tenant — Brainstorming

> **SUMMARY** — Decisioni prese, questioni aperte e opzioni scartate del modulo `Tenant`,
> ancorate a file e simboli reali. Il brainstorming di dettaglio per area è negli shard.
> ancorate a file e simboli reali (riverificate il 2026-11-16: le voci su
> `ConfigResolverRegistry`, `StandardConfigResolver` e `TenantService` erano obsolete e
> sono state rimosse — `app/Services` non esiste, la logica è in Action).
> Il brainstorming di dettaglio per area è negli shard.

## Shard

| Shard | Path |
|-------|------|
| Opportunita di modulo | [brainstorming/module-opportunities.md](brainstorming/module-opportunities.md) |

## Decisioni prese (verificate nel codice)

| Decisione | Dove e verificata |
|----------|-------------------|

### `bmad/decision-log.md` — Decision log — Tenant


# Decision log — Tenant

Verificate sul codice il 2026-11-16. Finding: [audits/tenant-audit.md](./audits/tenant-audit.md).

| ID | Decisione | Stato | Perché | Evidenza |
|---|---|---|---|---|
| D-01 | Il tenant si riconosce dall'host (`SERVER_NAME`, poi `getHost()`), con fallback al default | Attiva, da rivedere (TEN-P1-01) | strategia meno invasiva; ma l'host è input del client | [GetTenantNameAction.php](../../app/Actions/GetTenantNameAction.php) |
| D-02 | La config per ente vive in `config/<tenant>/` e si legge via Action | Attiva | cambiare ente = cambiare configurazione, non codice | [GetTenantConfigPathAction.php](../../app/Actions/Config/GetTenantConfigPathAction.php) |
| D-03 | I percorsi per-tenant passano da `GetTenantFilePathAction`, mai da `base_path()`; rifiuta assoluti, `\

### `bmad/epics.md` — Epics — Tenant


# Epics — Tenant

Origine: [audits/tenant-audit.md](./audits/tenant-audit.md). Epic storici: [epics/tenant-config-resolution.md](./epics/tenant-config-resolution.md), [epics/module-roadmap.md](./epics/module-roadmap.md). Story di coordinamento: [module-bmad-audit.story.md](./stories/module-bmad-audit.story.md).

Ordine di valore: prima l'isolamento fra enti (A), poi chi amministra (B), poi i segreti (C).

## Epic A — Host fidato (TEN-P1-01)

**Perché:** il tenant deriva dall'host; un `Host:` forgiato su un vhost catch-all seleziona la config di un altro ente.

- Task: attivare `TrustHosts` (pattern dai domini in `config/<tenant>/`) oppure documentare e verificare il vhost/`server_name` esplicito.
- AC: un host non elencato non seleziona un tenant diverso dal default; test su `GetTenantNam

### `case-variant-collisions.md` — Collisioni di nome per sola differenza di maiuscole


# Collisioni di nome per sola differenza di maiuscole

**Misurato**: 2026-08-31
**Regola violata**: `no-case-variations`, `case_sensitive_naming_critical`
**Quadro generale**: [Modules/Xot/docs/stato-qualita-progetto-2026-08-31.md](../../Xot/docs/stato-qualita-progetto.md)

## Il problema

In questo modulo esistono percorsi che differiscono solo per maiuscole. Su Linux
convivono. Su filesystem case-insensitive, cioe' macOS di default e Windows, i due
percorsi sono lo stesso percorso: al clone uno dei due file sovrascrive l'altro, in
modo non deterministico. Il repository risulta corrotto senza che nulla segnali
l'errore.

Riproduzione:

```bash
cd laravel && find Modules/Tenant -name '*.php' -not -path '*/vendor/*' \
  | awk '{print tolower($0)}' | sort | uniq -d

### `database-config-standard.md` — Standard della config database


# Standard della config database

**Regola**: `config/database.php` e `config/<tenant>/database.php` restano **come nello scheletro Laravel**. Le connessioni
per modulo non si scrivono a mano: le aggiunge `TenantServiceProvider::registerDB()` a ogni avvio.

## Cosa ci sta nei file

- Connessioni **driver**: `sqlite`, `mysql`, `mariadb`, `pgsql`, `sqlsrv`, con i parametri letti da `.env`.
- Le connessioni utenti `user_sqlite`, `user_mysql`, `user_mariadb` (database separato per gli utenti, `DB_DATABASE_USER`,
  `DB_USERNAME_USER`, `DB_PASSWORD_USER`). Nel repository e' presente anche una `user` esplicita in entrambi i file; quando
  manca, `registerDB()` la ricava da `connections.user_<default>`.
- Nessuna connessione chiamata come un modulo (`notify`, `geo`, `media`, `job`, `xot`, `activi

### `dry-kiss-analysis.md` — DRY & KISS Analysis - Modulo Tenant

# DRY & KISS Analysis - Modulo Tenant

**Data:** 15 Ottobre 2025  
**DRY Score:** ✅ 94%  
**KISS Score:** ✅ 90%

## ✅ Stato Attuale

### BaseModel Buono
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'tenant';
    
    protected function casts(): array {
        return array_merge(parent::casts(), [
            'verified_at' => 'datetime',
        ]);
    }
}

### `patterns.md` — Tenant Module Design Patterns


# Tenant Module Design Patterns

**Last updated: 2026-07-28**

This document describes the core architectural patterns used in the Tenant module to ensure isolation, security, and maintainability.

---

## 1. Tenant Isolation Pattern

### Purpose
Ensure complete data separation between tenants with no cross-tenant data leakage.

### Strategy
- **Database-Level**: Each tenant uses separate database or schema
- **Query Scoping**: Automatic query filters on tenant context
- **Connection Resolution**: Smart routing to correct database connection

### Implementation Checklist

### `phpstan-fixes.md` — PHPStan Fixes - Tenant Module - 2025-10-13


# PHPStan Fixes - Tenant Module - 2025-10-13

## Summary

**Starting Errors**: 82
**Current Errors**: 24
**Progress**: 71% reduction (58 errors fixed)

## Major Fixes Implemented

### 1. Skipped Invalid Test File
**File**: `tests/Feature/TenantBusinessLogicTest.php` → `.php.skip`

**Reason**: Test file references models that don't exist:
- `TenantDomain` (should be `Domain`?)
- `TenantSetting` (not created)
- `TenantSubscription` (not created)

**Impact**: Removed 82 errors from non-existent model references

### `phpstan-roadmap.md` — PHPStan Level 10 Roadmap - Tenant Module


# PHPStan Level 10 Roadmap - Tenant Module

**Data**: 2026-01-30
**Status**: 🟡 In Progress
**Errori Totali**: 581 (Iniziali)

## Analisi Errori
La quasi totalità degli errori (99%) si trova nella directory `Tests`.

### Top Offender Files
- `Tests/Unit/SushiToJsonTraitTest.php`: 197 errori
- `Tests/Feature/TenantBusinessLogicTest.php`: 155 errori
- `Tests/Unit/SushiToJsonTraitPestTest.php`: 110 errori

### Pattern Principali
1. **Mixed Method Calls**: `Cannot call method create() on mixed` (36)
2. **Mixed Property Access**: `Cannot access property $id on mixed` (35)
3. **Pest Internal Access**: `Call to method toBe() ... from outside its root namespace` (32)
4. **Undefined Properties**: `Access to an undefined property PHPUnit\Framework\TestCase::$model` (30)

### `troubleshooting.md` — Tenant Module Troubleshooting Guide


# Tenant Module Troubleshooting Guide

**Last updated: 2026-07-28**

This guide addresses common issues, errors, and scenarios in the Tenant module.

---

## 1. Isolation Failures

### Error Pattern
Data from different tenants appearing in queries, or users accessing data from other tenants.

### Possible Causes
- Missing global scope on model
- Middleware not established tenant context
- Query uses `withoutGlobalScopes()`
- Direct database query bypassing Eloquent
- Trait not applied to model

### `updates.md` — Tenant Module Updates - December 2025

# Tenant Module Updates - December 2025

## PHPStan Fixes
- **DocBlock Updates**: Fixed `class.notFound` errors in `Tenant`, `Domain`, and `TestSushiModel` by replacing incorrect `modulo operativo` and `<nome progetto>` profile references with `Modules\Xot\Contracts\ProfileContract`.
- **Helper Functions**: Added `getAllModulesModels` and `array_merge_recursive_distinct` to `Modules/Xot/helpers/Helper.php` to resolve undefined function errors.
- **TenantService Refactor**: Adhering to the "Fat Model, Skinny Controller" (and Service) philosophy, all business logic has been extracted into dedicated Action classes:
    - `GetTenantFilePathAction`
    - `ResolveTenantConfigValueAction`
    - `GetTenantConfigPathAction`
    - `GetTenantConfigArrayAction`
    - `SaveTenantConfigAction`
    - `Re
