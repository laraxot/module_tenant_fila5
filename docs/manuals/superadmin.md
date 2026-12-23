# Manuale superadmin — Tenant

## Scopo

Esplicitamente: **in questo modulo non esiste un superadmin
distinto dall'admin, per quanto verificato nel codice.**
Nessun pannello, ruolo o permesso superadmin è dichiarato in
`module.json` (l'unico provider Filament è `AdminPanelProvider`)
e non esiste una cartella `app/Policies` nel modulo. Ruoli e
permessi sono responsabilità del modulo User, richiesto da Tenant
insieme a Xot e UI.

## Accesso

Lo stesso dell'admin: pannello Filament Admin
(`Modules\Tenant\Providers\Filament\AdminPanelProvider`), con un
utente che nel modulo User abbia i permessi di amministrazione
della piattaforma. Se una base ospite definisce un ruolo
«superadmin» in User, per Tenant quel ruolo usa le stesse
schermate dell'admin: vedi [admin.md](admin.md).

## Operazioni passo passo

Nessuna operazione esclusiva del superadmin in Tenant. Le
operazioni reali — anagrafica `Tenant`, domini `Domain` /
`TenantDomain`, `TenantSetting`, `TenantSubscription`,
`DatabaseConfig` — sono quelle descritte in [admin.md](admin.md)
e non vanno duplicate qui con funzioni inventate.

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

- **Cercare il pannello superadmin** — non c'è: c'è il pannello
  Admin. Se non si entra, il problema è nei ruoli del modulo User.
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
