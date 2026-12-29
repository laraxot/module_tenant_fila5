---
created: 2026-12-16
document_type: story
title: "Module BMAD audit — Tenant"
status: review
updated: '2026-12-24'
module: Tenant
bmad: true
qmd: "story BMAD audit modulo Tenant inventario finding gate PHPStan Pest skip"
---
# Story: audit BMAD del modulo Tenant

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

## Acceptance

- [x] Inventario source-first (2026-11-16).
- [x] Audit + piano in `docs/bmad/`.
- [x] Pack ECC in `docs/bmad/ecc/`.
- [ ] Pest modulo eseguito in ambiente testing stabile.
- [ ] Finding P0/P1 chiusi con regressione.

## Riferimenti

- [audit](../../audit.md)
- [piano](../../piano-miglioramento.md)
- [ECC](../bmad/ecc/tenant-ecc-audit.md)

## Esito

Baseline audit aggiornata. PHPStan tree `Modules` a 0. Pest e chiusura P0/P1 aperti.
- [x] Inventario source-first misurato (2026-11-16).
- [x] Finding P0/P1/P2 con `path:line` in [audits/tenant-audit.md](../../audits/tenant-audit.md) (0 / 3 / 9).
- [x] Audit + piano in `docs/bmad/`; pack BMAD: purpose, architecture, decision-log, epics, brainstorming, indice.
- [x] Pack ECC in [docs/bmad/ecc](../bmad/ecc/00-index.md).
- [x] PHPStan `Modules/Tenant`: 0 errori.
- [ ] Pest modulo: **skip documentato** (bootstrap bloccato, DB test `10.100.200.53` non raggiungibile). Da rieseguire in ambiente testing stabile.
- [ ] P1 chiusi con regressione: [Epic A, B, C](../../epics.md).

## Riferimenti

- [audit](../../audit.md) · [piano](../../piano-miglioramento.md) (parzialmente superato) · [ECC](../bmad/ecc/tenant-ecc-audit.md)
- Story con data nel nome `module-bmad-audit-20260928.story.md`: duplicato storico, da rimuovere in Epic E.

## Esito

Audit completato, nessun codice, DB o import toccato. Aperti i 3 P1.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).

## Copie accorpate

Questa pagina riunisce anche `stories/0005-module-bmad-audit.story.md`, `stories/0026-module-bmad-audit.story.md`, `stories/0027-module-bmad-audit.story.md`, copie dello stesso testo.

Righe presenti solo nelle copie 0026 e 0027 (contano 8 finding P2 invece di 9):

> - [x] Finding P0/P1/P2 con `path:line` in [audits/tenant-audit.md](../../audits/tenant-audit.md) (0 / 3 / 8).
> - [x] Pack BMAD: purpose, architecture, decision-log, epics, brainstorming, indice.
> Baseline audit aggiornata: audit completato, nessun codice, DB o import toccato. PHPStan `Modules/Tenant` a 0. Aperti Pest e i 3 P1.
