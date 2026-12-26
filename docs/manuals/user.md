# Manuale utente normale — Tenant

## Scopo

Questo manuale dice una cosa sola, esplicitamente: **l'utente
normale non interagisce direttamente con il modulo Tenant.**
Non c'è nessuna schermata Tenant da aprire, nessun dato tenant da
compilare, nessuna impostazione da cambiare.

## Perché

- Tenant è infrastruttura: risolve *per quale organizzazione* si
  sta lavorando a partire dal dominio (`Tenant`, `TenantDomain`,
  `Domain`) e applica le impostazioni di quel tenant
  (`TenantSetting`).
- L'unico pannello Filament dichiarato in `module.json` è
  `AdminPanelProvider`: è per chi amministra la piattaforma, non
  per l'operatore.
- Identità, login, ruoli e permessi sono del modulo User, non di
  Tenant. Le policy stanno in `app/Models/Policies/`; i ruoli sono
  seminati da User (`super-admin`, `admin`, `moderator`,
  `editor`, `user`, `guest`).
- L'utente normale lavora nei moduli di dominio della sua
  organizzazione (fatturazione, magazzino, ecc. secondo la base):
  quei dati sono già isolati nel suo tenant senza che lui faccia
  nulla.

## Accesso

Nessun accesso specifico: si entra nell'applicazione come sempre,
dal dominio della propria organizzazione, con le credenziali
gestite dal modulo User. Se il dominio è quello giusto, il tenant
è quello giusto.

## Operazioni passo passo

Nessuna operazione in Tenant. Le uniche cose sensate da controllare
da utente normale, fuori da questo modulo:

1. Verificare di essere sul dominio della propria organizzazione
   prima di inserire dati: è il dominio che determina il tenant.
2. Se i dati mostrati sembrano di un'altra organizzazione, fermarsi
   e segnalarlo all'admin di piattaforma: non è un'impostazione
   che l'utente possa correggere da sé.

## Cosa non può fare

- Creare, modificare o cancellare domini (`DomainResource`, unica
  Resource del pannello `/tenant/admin`) o impostazioni
  (`SettingPage`): è lavoro dell'admin, vedi [admin.md](admin.md).
  Tenant e sottoscrizioni non hanno nemmeno una Resource: non li
  gestisce da pannello neppure l'admin.
- Cambiare la configurazione database del tenant
  (`DatabaseConfig`).
- Passare da un tenant all'altro dall'interfaccia: nessun
  selettore tenant per l'utente normale è evidenziato nel codice
  verificato.

## Errori frequenti

- **«Vedo i dati di un'altra ditta»** — quasi sempre dominio
  sbagliato o segnalazione da fare all'admin; non provare a
  «correggere» i dati a mano.
- **«Non trovo la voce Tenant nel menu»** — è normale: non deve
  esserci per questo ruolo.
- **Login rifiutato** — non è Tenant: credenziali e permessi sono
  del modulo User, rivolgersi a chi gestisce gli utenti.

## Screenshot da catturare

Nessuno per questo ruolo: non esiste una schermata Tenant per
l'utente normale da documentare. Se in una base ospite compare una
voce Tenant visibile all'utente normale, va segnalata come
anomalia da verificare (permessi del modulo User / pannello
Admin esposto), non documentata come funzione.
