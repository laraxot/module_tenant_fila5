---
title: "Tenant · Conoscenza"
type: reference
qmd: "Tenant Conoscenza indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Tenant · Conoscenza

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Digest parcheggio](#archive-parcheggio-2c628b6062) · `digests/archive-parcheggio.md`
- [Digest raw](#archive-raw-bb1010fc52) · `digests/archive-raw.md`
- [Agenti: wiki Tenant](#agents-34947056f5) · `wiki/agents.md`
- [Structure](#structure-79b465e5df) · `wiki/architecture/structure.md`
- [Second Brain Local Discipline (stub modulo)](#second-brain-local-discipline-3dfc91984d) · `wiki/concepts/second-brain-local-discipline.md`
- [XotBaseResourceTable Columns Enforcement — Tenant Module](#xotbase-table-columns-enforcement-4342b35c33) · `wiki/concepts/xotbase-table-columns-enforcement.md`
- [module-purpose.md](#module-purpose-b541e8f6f9) · `wiki/module-purpose.md`
- [Topic app](#app-c815d06c12) · `wiki/topics/app.md`

<a id="archive-parcheggio-2c628b6062"></a>

## Digest parcheggio

Fonte `digests/archive-parcheggio.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Digest parcheggio"
type: digest
status: active
qmd: "digest ceiling 100 archive-parcheggio"
~~~

</details>

# Digest parcheggio

Sorgenti fuse da `parcheggio/` (1 file):

- `parcheggio/README.md` — File parcheggiati — Tenant


<a id="archive-raw-bb1010fc52"></a>

## Digest raw

Fonte `digests/archive-raw.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Digest raw"
type: digest
status: active
qmd: "digest ceiling 100 archive-raw"
~~~

</details>

# Digest raw

Sorgenti fuse da `raw/` (8 file):

- `raw/README.md` — Raw LLM Wiki Sources
- `raw/index.md` — Raw Sources — Tenant
- `raw/root-import/license-renamed.md` — license-renamed
- `raw/root-import/readme.en-renamed.md` — Tenant
- `raw/root-import/changelog.md` — Changelog
- `raw/root-import/readme.it-renamed.md` — Tenant
- `raw/root-import/readme-en.md` — Tenant
- `raw/root-import/readme-it.md` — Tenant


<a id="agents-34947056f5"></a>

## Agenti: wiki Tenant

Fonte `wiki/agents.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Agenti: wiki Tenant"
type: reference
created: 2026-07-14
updated: 2026-12-16
~~~

</details>

# AGENTS.md — wiki Tenant

Fonte canonica: [istruzioni per le wiki di moduli e temi](../../../../Xot/docs/wiki/reference/raccolta-funzionalita.md#documenti-condensati-a67bf47cb7). Indice di questa wiki: index.md.


<a id="structure-79b465e5df"></a>

## Structure

Fonte `wiki/architecture/structure.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Structure"
module: "Tenant"
type: concept
tags: [structure]
created: 2026-07-14
updated: 2026-07-14
qmd: "structure"
related:
  - "./phpstan-corrections-january.md"
~~~

</details>




<a id="second-brain-local-discipline-3dfc91984d"></a>

## Second Brain Local Discipline (stub modulo)

Fonte `wiki/concepts/second-brain-local-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "second brain local discipline"
issues: []
discussions: []
title: "Second Brain Local Discipline (stub modulo)"
type: concept
tags: [second-brain, stub-canonical-xot]
created: "2026-05-22"
updated: "2026-05-22"
~~~

</details>

# Contratto wiki locale — stub

Politica LLM‑wiki condivisa: **fonte canonica** con il corpo del contratto nella wiki modulo **Xot**:

**[second-brain-local-discipline.md](../../../../Xot/docs/wiki/concepts/second-brain-local-discipline.md)**

Aggiornare il contratto generico solo lì; in questa wiki tenere solo decisioni/procedure **specifiche di questo modulo**.


<a id="xotbase-table-columns-enforcement-4342b35c33"></a>

## XotBaseResourceTable Columns Enforcement — Tenant Module

Fonte `wiki/concepts/xotbase-table-columns-enforcement.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "xotbase table columns enforcement"
issues: []
discussions: []
title: "XotBaseResourceTable Columns Enforcement — Tenant Module"
type: concept
sources: []
confidence: high
created: 2026-05-07
updated: 2026-05-07
tags: [xotbase, filament, tables, enforcement]
related:
  - ../../../../../../docs/wiki/concepts/xotbase-table-columns-enforcement.md
~~~

</details>

# Tenant Module: XotBaseResourceTable Columns

1 Table file populated with columns from the Domain model (Sushi-based).

Resources: Domain

- **DomainsTable**: id, name (Sushi model — columns defined in `getRows()` or `$fillable`)


<a id="module-purpose-b541e8f6f9"></a>

## module-purpose.md

Fonte `wiki/module-purpose.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "module-purpose.md"
type: concept
status: active
module: "Tenant"
tags: [docs, tenant, bmad]
created: 2026-10-06
updated: 2026-10-06
qmd: "purpose modulepurposemd"
~~~

</details>

# Tenant — Scopo modulo
Multi-tenancy: risoluzione configurazione per host (`SERVER_NAME` → config/host/), isolamento tenant, modelli tenant-aware. Provider `Filament/AdminPanelProvider` base `XotBasePanelProvider`.


<a id="app-c815d06c12"></a>

## Topic app

Fonte `wiki/topics/app.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic app"
type: digest
status: active
qmd: "digest ceiling 100 app"
~~~

</details>

# Topic app

Sintesi automatica di 3 documenti (chiave `app`).

## app

_Fonte: `app.md`_



## app

_Fonte: `bmad/app.md`_



## Versione HEAD

_Fonte: `it/config/app.md`_

~~~php
return [
    'timezone' => 'Europe/Rome',
    'locale' => 'it',
    'currency' => 'EUR',
    'date_format' => 'd/m/Y',
    'time_format' => 'H:i',
    'datetime_format' => 'd/m/Y H:i',
];
~~~
### Versione HEAD

## Collegamenti tra versioni di app.md
* [app.md](../../../xot/docs/install/app.md)
* [app.md](../../../tenant/docs/it/config/app.md)

### Versione Incoming

---
