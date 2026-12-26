# Manuale superadmin — Tenant

## Scopo

Esplicitamente: **Tenant non definisce un superadmin proprio.**
Il ruolo `super-admin` esiste ed è seminato dal modulo User
(`RoleSeeder`: `super-admin`, `admin`, `moderator`, `editor`,
`user`, `guest`, guard `web`; `super-admin` riceve tutti i
permessi). In Tenant non c'è un pannello separato: l'unico provider
Filament è `AdminPanelProvider` (`/tenant/admin`), le policy
stanno in `app/Models/Policies/`.

## Accesso

Lo stesso dell'admin: `/tenant/admin`, con un account con ruolo
`super-admin` (o `admin` con i permessi concessi) nel modulo User.
Per Tenant quel ruolo usa le stesse schermate dell'admin:
`DomainResource` e `SettingPage`, vedi [admin.md](admin.md).

## Operazioni passo passo

Nessuna operazione esclusiva del superadmin in Tenant. Le
operazioni di pannello reali — domini (`DomainResource`) e
impostazioni (`SettingPage`) — sono quelle descritte in
[admin.md](admin.md). `Tenant`, `TenantSubscription`,
`DatabaseConfig` non hanno Resource: crearli/configurarli è lavoro
di seed/configurazione della base ospite, tipicamente del
superadmin, non di una schermata.

Le decisioni che in pratica spettano a chi sta sopra l'admin
(creare un nuovo tenant per un nuovo cliente, associare domini di
produzione, cambiare la strategia di isolamento o
`config/database.php` / `config/modules.php` /
`config/metatag.php` della base) sono scelte di piattaforma e di
codice/configurazione della base ospite, non funzioni di un
pannello superadmin di questo modulo.

## Cosa non può fare

- Tutto ciò che non può fare l'admin da questo modulo: utenti e
  permessi (modulo User), branding/piani/prezzi (applicazione
  ospite), isolamento dei dati di dominio (singoli moduli).
- Non esiste un «passa a qualsiasi tenant e opera come lui»
  evidenziato nel codice verificato: se serve, va verificato/
  costruito nella base ospite, non dato per presente.

## Errori frequenti

- **Cercare il pannello superadmin** — non c'è: c'è `/tenant/admin`.
  Se non si entra, il problema è nei ruoli del modulo User.
- **Attribuire a Tenant i permessi** — Tenant dice per quale
  organizzazione si lavora, User dice chi sta lavorando e cosa
  può fare.
- **Cambiare configurazioni di piattaforma pensando siano per
  tenant** — distinguere `config/` della base (globale) da
  `TenantSetting` (per tenant).

## Screenshot da catturare

Nessuno specifico per il superadmin: le schermate sono quelle
dell'admin elencate in [admin.md](admin.md). Se una base ospite
mostra voci aggiuntive a un ruolo superadmin definito in User,
catturarle lì e documentarle nella base, non in questo modulo.
