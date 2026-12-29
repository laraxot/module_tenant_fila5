---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-19
qmd: "README"
issues:
  - "https://github.com/laraxot/module_tenant_fila5/issues/1"
discussions:
  - "https://github.com/laraxot/platform/discussions/304"
title: "Tenant — Multi-Tenancy"
description: "Modulo per il multi-tenancy, isolamento dati per tenant"
module: "Tenant"
alias: "tenant"
version: "1.0.0"
priority: 2
active: true
status: "core-multi-tenancy"
author: "Team Laraxot"
license: "Proprietary"
php_version: "^8.1"
core_version: "10.0"
dependencies: ["Xot", "User"]
extends: []
extended_by: 0
documentation_date: "2026-05-27"
---

# Tenant — Multi-Tenancy

## Scopo

Tenant è il modulo che gestisce il multi-tenancy dell'ecosistema. Il modello `Tenant` ha `slug`, `domain`, `database`, `settings` e una relazione `users()` molti-a-molti, che passa dal pivot `TenantUser` del modulo User. La tabella `tenants` sta sulla connessione `user`. È il layer che permette a più organizzazioni di coesistere in un'unica installazione.

## Religione

- **"Un database per tenant o row-level security"**: due politiche accettate, ma **mai mixate**
- **"Tenant è una primitiva, non un dettaglio"**: ogni modulo deve essere tenant-aware
- **"HasTenants trait su BaseUser"**: la relazione è nel trait, non in ogni modulo
- **"Salvataggio config con Action"**: `SaveTenantConfigAction` è il punto unico
- **"XotBase come fondamento"**: ogni risorsa tenant estende `XotBaseResource`

## Filosofia

Tenant crede che **l'isolamento dei dati sia un diritto, non un optional**. Ogni tenant ha la sua configurazione, le sue risorse, la sua sicurezza. Il sistema è progettato per **scalare orizzontalmente** aggiungendo tenant senza modificare il codice.

## Politica

- **Pivot `TenantUser`** (modulo User): `tenant_id`, `user_id`
- **`SaveTenantConfigAction`**: unico punto per salvare config tenant
- **`HasTenants` trait**: relazione `tenants()` su `BaseUser`
- **Slug + domain**: identificazione tenant tramite slug o dominio
- **`BaseTenant::$connection`**: supporto per database separati

## Zen

> **"Il tenant è un confine. Il confine è una promessa. La promessa è la privacy."**

Lo Zen di Tenant è l'**isolamento**. I dati di un tenant non possono mai essere visti, modificati o cancellati da un altro tenant. È una promessa architetturale, non una feature.

## Perché esiste

Le applicazioni SaaS moderne hanno bisogno di multi-tenancy per servire più clienti con un'unica installazione. Tenant esiste per **gestire questa complessità** in modo standardizzato.

## Cosa Mancherebbe (Gap Analysis)

| Gap | Severità | Suggerimento |
|-----|----------|--------------|
| Manca tenant impersonation | Alta | Aggiungere `ImpersonateTenantAction` |
| Nessun sistema di tenant billing | Alta | Integrare con `Billing` per fatturazione per tenant |
| Manca tenant backup isolato | Media | Aggiungere `TenantBackup` con restore selettivo |
| Nessun sistema di tenant analytics | Media | Aggiungere `TenantAnalytics` per usage tracking |
| Manca cross-tenant reporting | Bassa | Aggiungere `CrossTenantReport` per admin globali |

---

*Documento generato secondo le convenzioni del progetto — modulo `Tenant` — data 2026-05-27*

## Come funziona (verificato sul codice)

- **Risoluzione del tenant**: `Actions/GetTenantNameAction` legge `SERVER_NAME` (o l'header Host, o `app.url`),
  inverte il dominio (`foo.example.com` → `com/example/foo`) e cerca la cartella in `config/`;
  i symlink sono risolti al path reale. Fallback: `localhost`.
- **Config del tenant**: `Actions/Config/GetTenantConfigValueAction` unisce la config base con quella del tenant;
  `Actions/Config/SaveTenantConfigAction` e' il punto unico di scrittura.
- **Database**: `Providers/TenantServiceProvider::registerDB()` crea una connessione per ogni modulo copiando la default
  e la **alias sulla stessa istanza** della default (una sola sessione/transazione); le connessioni dichiarate
  esplicitamente nella config del tenant restano separate.
- **Modelli**: il modello `Tenant` del modulo ha `users()` come `BelongsToMany` e legge la connessione `user`; la relazione `tenants()` e la classe
  astratta `BaseTenant` stanno nel modulo **User** (`Models/Traits/HasTenants`, `Models/BaseTenant`).

## Indice della documentazione

Questo README e' l'**unico indice** della cartella `docs/` (rimossi `index.md`, `INDEX.md`, `00-index.md`,
`index-generated.md`: duplicati o generati).

- [Scopo del modulo](wiki/reference/raccolta-conoscenza.md#module-purpose-b541e8f6f9)
- [BMAD](bmad/index.md#00-index) · [Audit](stories/0028-module-bmad-audit.story.md)
- [ECC](bmad/ecc/00-index.md)
- [Story](stories/) · [Audit qualita' corrente](stories/0011-audit-qualita.story.md)
- [Wiki](./wiki/)
- [BMAD](./bmad/README.md) · BMAD index
- [ADR](./adr/README.md) · [Contratti](contracts/README.md) · [ECC](bmad/ecc/00-index.md)
- [Story](stories/) · [Audit qualita' corrente](stories/0011-audit-qualita.story.md)
- [Wiki](./wiki/) · [Roadmap](bmad/roadmap/README.md) · [Manuale utente](./manuals/manuale-utente.md)

Regole sui nomi: kebab-case, **nessuna data nel nome** di file o cartelle (la data va nel frontmatter).

## Raccolte tematiche

- [Conoscenza](wiki/reference/raccolta-conoscenza.md) · 8 fonti

<a id="tenant-users-relation-7745dd4bf9"></a>

## `Tenant::users()`: molti-a-molti su `tenant_user`

Gli utenti di un tenant stanno nella pivot `tenant_user` (`tenant_id`, `user_id`), creata dal modulo User; la relazione
inversa e' `HasTenants::tenants()` (User), un `belongsToManyX` sulla classe tenant di `XotData`.

`Tenant::users()` era un `hasMany(Modules\User\Models\User::class)` su `users.tenant_id`, colonna che non esiste: ogni
lettura falliva. In piu' l'import di `Modules\User\Models\User` creava il ciclo di dipendenze Tenant<->User segnalato da
`Modules/Xot/tests/Architecture/ModulesArchitectureTest.php`.

Ora (#621): `belongsToManyX(XotData::make()->getUserClass())`. Tenant non conosce il
modulo User, usa la classe utente configurata dal progetto; la pivot la indovina RelationX (`tenant_user`).
