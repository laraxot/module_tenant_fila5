---
title: "Testing in Tenant"
type: concept
tags: [tenant, testing, pest, phpstan, sushi]
created: 2026-06-05
updated: 2026-12-23
qmd: "Tenant testing Pest TestCase SQLite UUID connessioni alias Sushi JSON PHPStan mockService"
issues:
  - "https://github.com/laraxot/base_predict_fila5/issues/255"
  - "https://github.com/laraxot/platform/issues/52"
discussions:
  - "https://github.com/laraxot/base_predict_fila5/discussions/222"
related:
  - ../../../tests/TestCase.php
  - ../../../tests/Unit/Models/TenantTest.php
  - ../../../../Predict/docs/stories/phpstan-modules-remediation.story.md
---

# Testing in Tenant

## Pest PHP

`uses(\Modules\Tenant\Tests\TestCase::class)`.

## TestCase

- Il [TestCase](../../../tests/TestCase.php) usa `CreatesApplication` di Xot e `DatabaseTransactions` sulla connessione predefinita. Il rollback copre anche gli alias della medesima connessione. Una connessione distinta richiede isolamento separato.
- Helper: `tenantModel()`, `secondTenantModel()`, `sushiModel()`, `sushiJsonPath()`, `setCurrentTenant()`
- `mockService()` delega a `mockAppService()`. Per lo stato dei test Sushi usare le proprietà tipizzate `$model` e `$baseModel` del TestCase locale.

## Verifica indipendente in Predict

Le tre esecuzioni Pest hanno coperto **22 test distinti su 22 selezionati**, 98 asserzioni e nessun test saltato. Il processo di ogni esecuzione usava Bubblewrap con rete isolata, progetto in sola lettura, file di ambiente e directory scrivibili temporanei, SQLite usa e getta e connessioni Orbit in memoria.

| Prove | Test superati | Asserzioni |
|---|---:|---:|
| [Alias](../../../tests/Feature/ModuleConnectionAliasTest.php), [Sushi JSON](../../../tests/Integration/Traits/SushiToJsonIntegrationTest.php), [percorsi](../../../tests/Unit/Actions/Config/GetTenantFilePathActionTest.php) e [ID numerici in stringa](../../../tests/Unit/Actions/CreateJsonFileByRecordActionStringIdTest.php) | 14 | 68 |
| [Sushi CSV e array PHP](../../../tests/Unit/TenantStatementCoverageTest.php), filtri `csv trait` e `SushiToPhpArray` | 2 | 16 |
| [TenantTest](../../../tests/Unit/Models/TenantTest.php), compresi factory e cast delle impostazioni | 6 | 14 |

### Preparazione del modello

Su SQLite vuoto, la prima creazione fallisce con `no such table: tenants`. Il controllo della disponibilità del database esegue `SELECT 1` e quindi da solo non garantisce la presenza della tabella. Per ripetere la prova creare nel **solo database SQLite temporaneo** la tabella seguente prima di avviare Pest.

```sql
CREATE TABLE tenants (
    id TEXT PRIMARY KEY NOT NULL CHECK (length(id) = 36),
    name TEXT NOT NULL,
    slug TEXT UNIQUE,
    domain TEXT,
    "database" TEXT,
    is_active INTEGER,
    settings TEXT,
    updated_at TEXT,
    created_at TEXT
);
```

Dalla cartella `laravel/` eseguire `./vendor/bin/pest Modules/Tenant/tests/Unit/Models/TenantTest.php` nell'ambiente isolato. Il vincolo verifica la lunghezza dell'identificativo generato da [Tenant](../../../app/Models/Tenant.php). È una fixture ridotta, priva di dati reali. Nessuna migrazione è stata eseguita.

### Limiti e prossima verifica

Il [modello base di Tenant](../../../app/Models/BaseModel.php) usa `tenant`. Il [provider](../../../app/Providers/TenantServiceProvider.php) può risolverla sulla connessione predefinita. Il [modello base di User](../../../../User/app/Models/BaseModel.php) usa `user`. Sono presenti tre file `create_tenants_table.php` nelle [migrazioni User](../../../../User/database/migrations/). Prima del rilascio verificare su due database temporanei distinti quale connessione possiede la tabella e se le scritture vengono annullate su ciascuna. Le prove Sushi usano tenant in memoria e un file di test condiviso. Restano aperti l’isolamento tra database diversi e l’accesso tramite pannello Filament.

## PHPStan (2026-06-13)

- `SushiToJsonTraitIntegrationTest`: usare `secondTenantModel()->id` invece di `$this->secondTenant->id`
- Il TestCase locale espone i modelli tipizzati usati dalle suite Pest.

## Quality gate

```bash
cd laravel
./vendor/bin/pest Modules/Tenant/tests
./vendor/bin/phpstan analyse Modules/Tenant
```

## Completamento

- [ ] Test integrazione multi-tenant con Filament panel bound
- [ ] Verificare su tenant distinti la copia isolata di configurazione di [GetTenantFilePathAction](../../../app/Actions/Config/GetTenantFilePathAction.php) per i file JSON Sushi.
