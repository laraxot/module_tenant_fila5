---
title: "Cartelle in minuscolo nel modulo Tenant"
type: concept
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [lowercase]
qmd: "tenant lowercase directories"
---

# Cartelle in minuscolo nel modulo Tenant

<a id="lowercase-database-factories-directory"></a>

## Directory database lowercase — factories

Fonte `wiki/concepts/lowercase-database-factories-directory.md`, tipo concept, creata 2026-07-01, aggiornata 2026-07-01.

Il modulo Tenant usa **solo** cartelle `database/` in minuscolo, allineate a Laravel e `composer.json` PSR-4.

### Regola

| Canonico | Vietato |
|----------|---------|
| `database/factories/` | `database/Factories/`, `database/Factories_/`, `database/Factories_old/` |
| `database/seeders/` | `database/Seeders/` |
| `database/migrations/` | `database/Migrations/` |

Regola progetto: [modules-structure-rules.md#database-folder-lowercase-rule](../../../../../../bashscripts/ai/wiki/concepts/modules-structure-rules.md#database-folder-lowercase-rule).

### Perché `Factories_/` non deve esistere

- Suffisso `_` o `_old` = copia stale, spesso in `.gitignore` ma ancora su disco → confusione su quale factory sia attiva.
- `composer.json` del modulo mappa `Modules\Tenant\Database\Factories\` → `database/factories/` (minuscolo).
- Duplicati CamelCase possono contenere import errati (es. `User\Models\Tenant` vs `Tenant\Models\Tenant`).

### Stato 2026-07-01

- **Canonico:** `database/factories/` (tutte le factory attive).
- **Rimosso:** `database/Factories_/` (copia stale, solo `DomainFactory` obsoleto + `.gitkeep`).
- **Rimosso:** `database/Factories/` (duplicato CamelCase già coperto in `factories/`).

Audit repo: `bash bashscripts/tools/audit-database-folder-lowercase.sh Tenant`

### Checklist agente

1. Nuova factory → solo `database/factories/{Model}Factory.php`.
2. Mai creare `Factories_`, `Factories_old`, `Seeders` maiuscolo.
3. File superato → `{Name}Factory.php.bak` **in-place** in `factories/`, non nuova cartella parallela.

<a id="lowercase-tests-directory"></a>

## Lowercase Tests Directory

Fonte `wiki/concepts/lowercase-tests-directory.md`, tipo concept, creata 2026-06-30, aggiornata 2026-06-30.

Il modulo Tenant deve usare solo `tests/` come cartella dei test.

### Regola

- `laravel/Modules/Tenant/tests/` e' la cartella canonica.
- `laravel/Modules/Tenant/Tests/` non deve esistere.
- I test devono restare Pest/PHP sotto la cartella minuscola.

### Motivo

`nwidart/laravel-modules` e Composer PSR-4 lavorano meglio con un solo path canonico per namespace/test. La doppia cartella `Tests`/`tests` crea ambiguita' su filesystem case-sensitive, aumenta il rumore PHPStan e puo' duplicare classi di test gia' presenti.

### Applicazione

Il contenuto di `Tests/` era gia' presente in `tests/`; la directory duplicata maiuscola e' stata rimossa.
