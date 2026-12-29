---
created: 2026-11-30
title: "Indice operativo dei contratti — Tenant"
type: index
module: Tenant
status: active
updated: 2026-12-24
---

# Indice operativo dei contratti — Tenant

Registro generato dai contratti presenti in questa cartella (ADR 0012 di Xot). Copertura = invarianti con `->group('<ID>')` in `tests/` del modulo, contate il 2026-11-26. Comandi da `laravel/`; un gruppo = una promessa: `vendor/bin/pest Modules/Tenant/tests --group=<ID>`.

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| Risoluzione del tenant dall'host | `get-tenant-name-action` (file non piu' in cartella) | `Modules\Tenant\Actions\GetTenantNameAction` | TENANT-NAME-INV-1..5 | non coperto | `vendor/bin/pest --group=TENANT-NAME-INV-1` (idem -2..-5) |
| Percorso file del tenant (anti-traversal) | `get-tenant-file-path-action` (file non piu' in cartella) | `Modules\Tenant\Actions\Config\GetTenantFilePathAction` | TENANT-PATH-INV-1..3 | non coperto | `vendor/bin/pest --group=TENANT-PATH-INV-1` (idem -2, -3) |
| Salvataggio config tenant | `save-tenant-config-action` (file non piu' in cartella) | `Modules\Tenant\Actions\Config\SaveTenantConfigAction` | TENANT-SAVE-INV-1..4 | non coperto | `vendor/bin/pest --group=TENANT-SAVE-INV-1` (idem -2..-4) |

Marker `@contract` nel docblock: mancante (fuori scope docs) in tutte e tre le Action.

Invarianti senza un test individuato: `TENANT-NAME-INV-4`, `TENANT-SAVE-INV-4`.

## Inventario

Tutte le 19 Action hanno avuto un contratto; l'elenco completo, con i file rimasti in cartella, e' nel
[README](README.md). Oltre alla tabella sopra sono presenti:

- [get-ente-data-action](get-ente-data-action.md)
- [get-tenant-config-value-action](get-tenant-config-value-action.md)
- [get-tenant-model-class-action](get-tenant-model-class-action.md)
- [get-tenant-model-instance-action](get-tenant-model-instance-action.md)

Usa lo standard di authoring [Xot](../../../Xot/docs/contracts/contract-authoring-standard.md) e il template [_template.md](_template.md). Il comportamento legacy e' documentato cosi' com'e' e non e' un modello per codice nuovo.
