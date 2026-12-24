---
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
| Risoluzione del tenant dall'host | [get-tenant-name-action](get-tenant-name-action.md) | `Modules\Tenant\Actions\GetTenantNameAction` | TENANT-NAME-INV-1..5 | non coperto | `vendor/bin/pest --group=TENANT-NAME-INV-1` (idem -2..-5) |
| Percorso file del tenant (anti-traversal) | [get-tenant-file-path-action](get-tenant-file-path-action.md) | `Modules\Tenant\Actions\Config\GetTenantFilePathAction` | TENANT-PATH-INV-1..3 | non coperto | `vendor/bin/pest --group=TENANT-PATH-INV-1` (idem -2, -3) |
| Salvataggio config tenant | [save-tenant-config-action](save-tenant-config-action.md) | `Modules\Tenant\Actions\Config\SaveTenantConfigAction` | TENANT-SAVE-INV-1..4 | non coperto | `vendor/bin/pest --group=TENANT-SAVE-INV-1` (idem -2..-4) |

Marker `@contract` nel docblock: mancante (fuori scope docs) in tutte e tre le Action.

Invarianti senza un test individuato: `TENANT-NAME-INV-4`, `TENANT-SAVE-INV-4`.

## Backlog contract

Action ad alto rischio senza contract (`laravel/Modules/Tenant/app/Actions/`):

- `Json/CreateJsonFileByRecordAction.php`, `Json/UpdateJsonFileByRecordAction.php`, `Json/DeleteJsonFileByRecordAction.php` (scrivono e cancellano file di contenuto)
- `Config/GetTenantConfigValueAction.php` (overlay della config; vedi ADR `tenant-config-is-resolved-by-action`)
- `Models/ResolveTenantModelClassAction.php` (usa `SaveTenantConfigAction` e la morph map del tenant)
- `Modules/GetTenantModulesAction.php`, `Config/GetTenantConfigPathAction.php`

Totale Action in `app/Actions`: 19 file `.php`. Contract formali: 3.

## Altre voci

- [get-ente-data-action](get-ente-data-action.md)
- [get-tenant-config-value-action](get-tenant-config-value-action.md)
- [get-tenant-model-class-action](get-tenant-model-class-action.md)
- [get-tenant-model-instance-action](get-tenant-model-instance-action.md)
- e il template [_template.md](_template.md). Il comportamento legacy e' documentato cosi'
