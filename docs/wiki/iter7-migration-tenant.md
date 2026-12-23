# Migrazione iTER7 → Tenant

Migrato da dade1987/gestionale_commesse (iTER7) con permesso dell'autore, adattato ai confini Laraxot.

## Fusioni

- `Modules/Tenancy` (iTER7) → **Tenant**: là tenancy Filament
  per-pannello, attiva solo su studio, trait `BelongsToTenant` e
  scope fuori pannello. Qui: isolamento per ditta dall'inizio —
  `TenantContext` (ditta corrente), trait
  `app/Models/Traits/BelongsToTenant.php` (filtra e riempie
  `tenant_id` con contesto impostato, `scopeAcrossTenants()` come
  eccezione controllata). In questo progetto lo usa solo
  `tests/Fixtures/Traits/BelongsToTenantProbe`, con il test
  `BelongsToTenantTest`; i modelli di dominio lo applicano nei
  progetti che ne hanno. Non si cancella perché «non usato» qui.
- `Modules/Platform` (iTER7) → **Tenant**: feature visibility per
  account (`AccountFeatures`, `PlatformSetting`) diventa
  `TenantFeatureEnum` + `TenantFeatureSetting` + azioni
  accendi/controlla, default in `config/tenant-features.php`.
  Configurazione per ditta, **niente pannelli per settore**: i
  mestieri sono pacchetti dati, non superfici separate.
- Anagrafica tenant/domini/impostazioni/sottoscrizioni era già in
  questa repo: non duplicata.

## Confini

- Identità, login, ruoli: modulo User. Tenant dice per quale ditta
  si lavora e quali funzioni sono accese.
- Ogni modulo di dominio applica `BelongsToTenant` ai propri modelli.

## Residui

- Middleware/job che imposta `TenantContext` da dominio/sessione
  nella base ospite; applicazione del trait ai modelli di dominio
  negli altri moduli (uno per swarm).
- Schermata Filament funzioni ditta nel pannello esistente.

Enum Laraxot (correzione 2026-12-23): `TenantFeatureEnum` implementa
`HasColor, HasIcon, HasLabel` con `Modules\Xot\Traits\EnumTrait`;
label/color/icon/description da traduzioni `values.<valore>.*` nei file
lang `*_enum.php` (it/en, de), niente hardcoded.
