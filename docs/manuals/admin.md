# Manuale admin — Tenant

## Scopo

L'admin di piattaforma è l'unico ruolo che interagisce davvero con
Tenant dal pannello: gestisce i **domini** che risolvono il tenant e
le **impostazioni** di piattaforma. Anagrafica tenant
(`Tenant`, `TenantDomain`), sottoscrizioni (`TenantSubscription`) e
configurazione database (`DatabaseConfig`) sono modelli reali ma
**senza Resource Filament dimostrata**: non sono operazioni di
pannello finché la base non le espone.

## Accesso

1. Aprire `/tenant/admin` (login `/tenant/admin/login`), pannello
   dichiarato in `module.json`:
   `Modules\Tenant\Providers\Filament\AdminPanelProvider`.
2. Credenziali e permessi sono del modulo User (ruoli `super-admin`,
   `admin`, `moderator`, `editor`, `user`, `guest`): senza il ruolo
   giusto, Tenant da solo non fa entrare nessuno. Le policy del
   modulo stanno in `app/Models/Policies/`.

![Login pannello Tenant](assets/login.webp)

![Dashboard pannello Tenant](assets/dashboard.webp)

## Operazioni passo passo

### Creare un dominio

1. In `/tenant/admin` aprire la risorsa domini (`DomainResource`,
   unica Resource del modulo).
2. Creare il dominio (`/tenant/admin/domains/create`) e associarlo
   al tenant secondo i campi reali del form.
3. Verificare che aprendo quel dominio l'applicazione risolva il
   tenant giusto: è il dominio che determina il contesto.

![Creazione dominio](assets/domini-crea.webp)

### Modificare un dominio

1. Dall'elenco domini aprire il record (es.
   `/tenant/admin/domains/localhost/edit` nell'istanza di prova).
2. Correggere associazione/dati e salvare.
3. Ricontrollare dal dominio stesso che il contesto sia quello
   atteso prima di toccare i dati di dominio.

![Modifica dominio](assets/domini-modifica.webp)

### Impostazioni

1. Aprire `/tenant/admin/setting` (`SettingPage`).
2. Modificare solo i valori previsti; distinguere impostazioni di
   piattaforma da quelle per tenant (`TenantSetting`,
   `TenantFeatureSetting` sono modelli: se un valore non compare in
   pagina, non è modificabile da pannello).
3. Salvare e ricontrollare l'effetto dal dominio del tenant.

![Impostazioni Tenant](assets/impostazioni.webp)

### Tenant, sottoscrizioni, database (non da pannello)

`Tenant`, `TenantSubscription`, `DatabaseConfig` e le
configurazioni `config/database.php`, `config/modules.php`,
`config/metatag.php` si gestiscono a livello di base ospite
(seed/configurazione), non da questo pannello. La strategia di
isolamento attiva va verificata in ciascuna base: non assumere che
sia la stessa ovunque. Piani e policy commerciali restano
dell'applicazione ospite.

## Cosa non può fare (da questo modulo)

- Gestire utenti, login, ruoli e permessi: modulo User.
- Creare tenant o sottoscrizioni da pannello: nessuna Resource
  dimostrata (vedi errori in [README.md](README.md)).
- Decidere branding, piani e prezzi: applicazione ospite.
- Applicare l'isolamento ai dati di dominio: ogni modulo applica
  il contesto tenant ai propri dati.

## Errori frequenti

- **Tenant creato ma «non si vede»** — manca il dominio associato
  (`Domain`/`TenantDomain`): senza dominio il contesto non si
  risolve.
- **Dominio che punta al tenant sbagliato** — controllare
  l'associazione in `DomainResource` prima di toccare i dati.
- **Impostazione modificata senza effetto** — verificare se il
  valore letto è quello di `TenantSetting` o il default in
  `config/` della base ospite.
- **Accesso al pannello negato** — problema di utente/ruoli nel
  modulo User, non di Tenant.
- **Cercare «Tenant» o «Sottoscrizioni» nel menu** — non ci sono:
  l'unica Resource è `DomainResource`, più `SettingPage`.

## Screenshot

Reali e referenziati sopra (`assets/*.webp`, catture 2026-12-01,
metadati in `screenshots.json`). Da ricatturare quando cambiano
pannello o etichette, con tenant/dominio di prova, mai dati reali
di un cliente: login, dashboard, creazione dominio, modifica
dominio, impostazioni.
