---
title: "Manuale utente Tenant"
type: user-manual
status: active
module: Tenant
updated: 2026-11-30
---

# Manuale utente Tenant

Sintesi rapida. Il dettaglio con le fonti verificabili è nel
[manuale utente](manuale-utente.md) e nel [manuale actor-oriented](../manuale-uso-attori.md).
Tenant delimita contesto, dominio, configurazione e isolamento dei dati.

## Attori e uso

| Attore | Uso verificato |
|---|---|
| Ospite | Vede un'esperienza pubblica solo se la richiesta risolve un tenant attivo. |
| Utente autenticato/gruppo | Opera nel tenant corrente, solo nei pannelli che abilitano la tenancy. |
| `tenant::admin` | Supera le policy del modulo Tenant. |
| Super-admin | Supera le policy e modifica le impostazioni della pagina Tenant. |

Non cambiare tenant per aggirare una policy.

## Evidenza visuale

![Front office condiviso; il contesto tenant non ha una schermata propria](assets/front-office-home.png)

Front office condiviso; il contesto tenant non ha una schermata propria.
