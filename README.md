---
title: "Tenant — multi-tenancy Laraxot"
type: note
created: 2026-01-20
updated: 2026-12-28
---

# Tenant — multi-tenancy Laraxot

## Scopo: perché esiste

Una sola installazione deve servire più organizzazioni — ditte,
enti, clienti — senza mescolare dati e configurazioni. Tenant è il
mattoncino che definisce chi è il tenant corrente, da quale dominio
arriva e con quali impostazioni, così i moduli di dominio lavorano
già dentro il perimetro giusto invece di reinventare l'isolamento.

## Cosa fa

- Anagrafica tenant con domini associati (`Tenant`, `TenantDomain`,
  `Domain`), impostazioni per tenant (`TenantSetting`) e
  sottoscrizioni (`TenantSubscription`).
- Configurazione database per tenant (`DatabaseConfig`,
  `config/database.php`) e configurazioni di moduli e metatag per
  tenant (`config/modules.php`, `config/metatag.php`).
- Action dedicate a domini, configurazione, traduzioni e moduli
  (`app/Actions/`), pannello Filament di gestione.
- Strategia di isolamento configurabile dall'applicazione ospite,
  come dichiarato nel README attuale: **da verificare** quale
  strategia è attiva in ciascuna base che lo monta.

## Confini: cosa non fa

- Non gestisce identità, login, ruoli e permessi: stanno nel modulo
  User. Tenant dice *per quale organizzazione* si lavora, User dice
  *chi* sta lavorando.
- Non contiene logica di dominio dei tenant: ogni modulo applica
  l'isolamento ai propri dati secondo il contesto tenant.
- Branding, policy commerciali e piani restano dell'applicazione
  ospite; qui stanno struttura e configurazione.

## Installazione come submodule Laraxot

Nelle basi Laraxot si monta come submodule Git in
`laravel/Modules/Tenant` (branch `dev`), attivo in
`modules_statuses.json`; provider e pannello Filament dichiarati in
`module.json`, che richiede Xot, User e UI.

## Stack

Laravel 13, Filament 5, PHP ^8.3 dichiarato in `module.json`
(badge README ^8.4: **da allineare**). Nessuna dipendenza Composer
esterna dichiarata: vive dentro l'ecosistema Laraxot.

## Documentazione

- Indice: `docs/README.md`, manuali: `docs/manuals/`
- Decisioni: `docs/adr/`, contratti: `docs/contracts/`
- Second brain: `docs/wiki/`, `docs/llm-wiki/`, `docs/bmad/`
