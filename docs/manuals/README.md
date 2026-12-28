# Manuali — Tenant (multi-tenancy Laraxot)

Indice dei manuali d'uso del modulo `laraxot/module_tenant_fila5`
(montato nelle basi Laraxot come `laravel/Modules/Tenant`, branch `dev`).

## A cosa serve il modulo

Una sola installazione serve più organizzazioni — ditte, enti,
clienti — senza mescolare dati e configurazioni. Tenant definisce
chi è il tenant corrente, da quale dominio arriva e con quali
impostazioni; i moduli di dominio lavorano già dentro quel perimetro.

Modelli reali (`app/Models/`, verificato 2026-12-25): `Tenant`,
`TenantDomain`, `Domain`, `TenantSetting`, `TenantFeatureSetting`,
`TenantSubscription`, `DatabaseConfig` (più `TestSushiModel`, da
rimuovere o spostare nei test). Le policy stanno in
`app/Models/Policies/`, non in `app/Policies/`.

Tenant **non** gestisce identità, login, ruoli e permessi: stanno
nel modulo User (richiesto in `module.json` insieme a Xot e UI;
`phpVersion: ^8.3`). Tenant dice *per quale organizzazione* si
lavora, User dice *chi* sta lavorando. Ruoli seminati da User:
`super-admin`, `admin`, `moderator`, `editor`, `user`, `guest`.

## Superficie reale del pannello (verificata)

Pannello Filament `Modules\Tenant\Providers\Filament\AdminPanelProvider`,
percorso rilevato dagli screenshot reali: `/tenant/admin`
(login `/tenant/admin/login`).

- Resource: **solo `DomainResource`** (`app/Filament/Resources/`).
- Pages: `Dashboard`, `SettingPage` (`/tenant/admin/setting`).
- **Non** esistono Resource per `Tenant`, `TenantSetting`,
  `TenantSubscription`, `DatabaseConfig`: anagrafica tenant,
  sottoscrizioni e configurazione database non sono operazioni di
  pannello dimostrate; sono modelli/configurazione della base
  ospite finché non vengono esposte. I manuali lo dicono invece di
  inventare schermate.

## Chi interagisce davvero — e perché

| Tipo di utente | Interagisce? | Perché | Manuale |
|---|---|---|---|
| Utente normale (operatore dell'organizzazione) | **No, non direttamente** | Nessuna schermata Tenant per lui: lavora nei moduli di dominio, dentro il tenant già risolto dal dominio. | [user.md](user.md) |
| Admin (amministratore di piattaforma / base) | **Sì** | Gestisce i domini (`DomainResource`) e le impostazioni (`SettingPage`) in `/tenant/admin`. | [admin.md](admin.md) |
| Superadmin | **Ruolo User, non modulo** | `super-admin` è seminato da User con tutti i permessi; in Tenant usa le stesse schermate dell'admin, più le scelte di piattaforma/configurazione della base. | [superadmin.md](superadmin.md) |

## Screenshot reali

Esistono in `docs/manuals/assets/` (metadati in `screenshots.json`,
catture 2026-12-01 su istanza di prova, status 200; esistenza e
metadati riverificati 2026-12-25, contenuto visivo da ricontrollare
prima del push):

- `assets/login.webp` — `/tenant/admin/login`
- `assets/dashboard.webp` — `/tenant/admin`
- `assets/domini-crea.webp` — `/tenant/admin/domains/create`
- `assets/domini-modifica.webp` — `/tenant/admin/domains/localhost/edit`
- `assets/impostazioni.webp` — `/tenant/admin/setting`

## Errori e incoerenze (segnalati, non corretti nel codice)

1. **File manuali obsoleti/duplicati — NON cancellati**:
   `docs/manuals/manuale-utente.md` e `docs/manuals/user-manual.md`
   duplicano `user.md`/`admin.md` con nomi vecchi. Assorbire e poi
   rimuovere con decisione esplicita.
2. **Policy fuori posto**: `app/Models/Policies/` invece di
   `app/Policies/`. Spostare o documentare registrazione.
3. **`composer.json` vuoto**: `require: {}` e chiave non standard
   `repositories_comment`; nessun vincolo `php` (in `module.json`
   `^8.3`). Allineare: dichiarare dipendenze reali o dichiarare
   esplicitamente che vive solo nell'ecosistema Laraxot.
4. **`TestSushiModel` in `app/Models/`**: modello di test in
   produzione. Spostare in `tests/` o rimuovere.
5. **Badge PHP incoerente**: README repo `^8.4` vs `module.json`
   `^8.3`. Allineare a `^8.3` o giustificare.
6. **Tenant/sottoscrizioni senza Resource**: se devono essere
   gestibili da pannello, vanno create `TenantResource` e
   `TenantSubscriptionResource` con policy e test; finché mancano,
   non documentarle come funzioni.

## Ospite non loggato e cap docs

- [Ospite non loggato (guest)](guest.md)

Regola: `docs/` max 100 file `.md` ricorsivi e 10 sottocartelle ricorsive; guard `scripts/check-docs-cap.py` da eseguire prima di ogni push che tocca `docs/`.

## Prototipo manuals (28/12/2026)

File minimi obbligatori in `docs/manuals/`: `README.md` (indice),
`guest.md`, `user.md`, `admin.md`, `superadmin.md`,
`assets/README.md` (indice catture: reali esistenti citati + capture
list mancanti esatta). `commercialista.md` solo dove il ruolo è reale
(base e modulo Fabrino: `accountant_readonly`). Pagine argomento extra
solo se già reali in repo, linkate da questo indice, mai duplicati
`manuale-utente.md`/`user-manual.md`. Cap: `docs/` max 100 `.md`
ricorsivi e 10 sottocartelle ricorsive, guard
`scripts/check-docs-cap.sh`. Screenshot solo reali (app accesa, seed
sintetico dichiarato), nessun mockup presentato come reale.
