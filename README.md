---
id: module-tenant-readme
title: "Tenant — Multi-tenancy e Isolamento Organizzativo"
type: module-readme
category: module-documentation
module: Tenant
status: active
tags: [tenant, multitenancy, isolation, organization]
created: 2026-09-14
updated: 2026-11-26
qmd: "tenant multitenancy isolation domains configuration module documentation"
issues:
  - "https://github.com/laraxot/module_tenant_fila5/issues/56"
related:
  - "./docs/"
sources: []
---

# Tenant

> **Multi-tenancy per applicazioni Laravel.**

Modulo Composer standalone (`laraxot/module_tenant_fila5`): una singola
installazione serve più organizzazioni con dati e configurazioni isolate. La
strategia di isolamento (database separato, connessione o scoping) è
configurabile dall'app ospite; branding, ruoli e policy restano al di fuori
del modulo.

<p align="center">
  <img src="https://raw.githubusercontent.com/laraxot/module_tenant_fila5/dev/docs/manuals/assets/dashboard.webp" width="880" alt="Dashboard admin del modulo Tenant">
</p>

[![PHP](https://img.shields.io/badge/PHP-%E2%89%A58.3-777BB4.svg)](composer.json)
[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20.svg)](https://laravel.com/)
[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)
[![PRs](https://img.shields.io/badge/PRs-welcome-brightgreen.svg)](#contribuire)

## Cosa fa

- **Entità tenant** — modello `Tenant` con slug, dominio, database e
  impostazioni; identificazione via `Tenant::currentTenant()`.
- **Domini multipli** — associazioni tenant↔dominio (`Domain`,
  `TenantDomain`) per routing multi-dominio e sottodominio.
- **Configurazione per tenant** — `TenantSetting` e `SaveTenantConfigAction`
  come punto unico di salvataggio; `HasTenants` trait per le relazioni utente.
- **Isolamento dati** — supporto per database separati per tenant
  (`BaseTenant::$connection`, `DatabaseConfig`) oltre allo scoping.
- **Subscription e abbonamenti** — modello `TenantSubscription` per piani e
  accesso.
- **Interfaccia admin Filament** — risorse per tenant, domini e impostazioni.

## Documentazione

- [Mappa della documentazione](docs/README.md)
- [Manuale utente](docs/manuals/manuale-utente.md)
- [ADR — decisioni architetturali](docs/adr)
- [Contratti delle Action](docs/contracts)
- [Profilo GitHub del repository](.github/README.md)
- [Changelog](CHANGELOG.md)

## Sviluppo

- Branch di lavoro: `dev`. Commit con convenzione
  [Conventional Commits](https://www.conventionalcommits.org/) e riferimento
  all'issue (`#N`) nel titolo o nel corpo.
- Test Pest eseguiti nel contesto dell'applicazione Laravel ospite
  (`cd laravel && vendor/bin/pest Modules/Tenant` nel checkout di sviluppo).
- La documentazione del modulo vive in `docs/` e non supera le 100 pagine
  Markdown per cartella.

## Contribuire

Issue e pull request sono benvenuti su
[GitHub](https://github.com/laraxot/module_tenant_fila5). Leggi prima
`docs/README.md` e i contratti in `docs/contracts/`; ogni modifica deve citare
l'issue di riferimento.

---

**Modulo** `tenant` · **Laraxot ecosystem** · package standalone per applicazioni Laravel
