---
<<<<<<< .merge_file_1OdtU5
<<<<<<< .merge_file_A1KJar
title: "Contratti — Tenant"
=======
title: "Contratti"
>>>>>>> .merge_file_EV5py1
=======
title: "Contratti"
>>>>>>> .merge_file_NgTRBF
type: index
tags: [contracts, actions, interfaces]
created: 2026-11-18
updated: 2026-11-18
<<<<<<< .merge_file_1OdtU5
=======
qmd: "contratti tenant metodo harness contratto comportamento action input output invarianti effetti collaterali"
>>>>>>> .merge_file_NgTRBF
---

# Contratti

## Metodo Harness

Un contratto descrive una singola operazione pubblica con effetti collaterali, chiamate esterne o invarianti di dominio. Documenta il comportamento osservabile, inclusi errori e non-goals, senza trasformare ogni metodo interno in un contratto.

Ogni invariante ha un ID stabile nel formato `TENANT-INV-N`; il test Pest corrispondente usa lo stesso ID come group. La classe implementatrice deve contenere `@contract docs/contracts/<file>.md`; contratto, codice e test cambiano nello stesso commit.

Cosa promette la superficie pubblica di questo pacchetto: le Action che scrivono dati, chiamano servizi esterni o hanno
effetti collaterali, e le interfacce (`app/Contracts`). Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`.
<<<<<<< .merge_file_1OdtU5

<<<<<<< .merge_file_A1KJar
- [get-tenant-name-action](get-tenant-name-action.md)
- [get-tenant-file-path-action](get-tenant-file-path-action.md)
- [save-tenant-config-action](save-tenant-config-action.md)
- Template: [_template](_template.md)
=======
## Contratto di comportamento di un'Action

Un file per Action, nome in kebab-case della classe (`create-ticket-action.md`), frontmatter `type: contract` e
`action: <FQCN>`, e queste sei sezioni nell'ordine:

```markdown
## Input
## Output
## Invarianti
## Effetti collaterali
## Errori
## Non fa
```

Il docblock dell'Action rimanda al file con la riga `Contratto di comportamento: docs/contracts/<file>.md`.
Chi cambia il comportamento aggiorna il contratto nello stesso commit.

## Contratti

>>>>>>> .merge_file_EV5py1
=======

## Contratto di comportamento di un'Action

Un file per Action, nome in kebab-case della classe (`create-ticket-action.md`), frontmatter `type: contract` e
`action: <FQCN>`, e queste sei sezioni nell'ordine:

```markdown
## Input
## Output
## Invarianti
## Effetti collaterali
## Errori
## Non fa
```

Il docblock dell'Action rimanda al file con la riga `Contratto di comportamento: docs/contracts/<file>.md`.
Chi cambia il comportamento aggiorna il contratto nello stesso commit.

## Contratti

>>>>>>> .merge_file_NgTRBF
