# Manuale admin — Tenant

L'admin di piattaforma usa il pannello `tenant/admin` per
controllare quali domini l'installazione riconosce e, se
super-admin, per l'identità del sito. Ruoli: `tenant::admin` e
`super-admin` (policy in `app/Models/Policies/`, assegnazione nel
modulo User).

## Come funzionano i domini

I domini non si creano dal pannello: ogni dominio è una cartella
di `config/` con almeno un file `.php` di configurazione, e il
nome si legge al contrario (`www.cliente.it` diventa
`config/it/cliente/`). L'elenco in `/tenant/admin/domains` è
ricavato da quelle cartelle (`Domain`, modello Sushi su
`GetDomainsArrayAction`): è una vista della configurazione, non un
archivio da modificare. Nel form di dettaglio il campo **Dominio** è
in sola lettura, perché il nome è il percorso della cartella.

Per associare un nuovo dominio serve quindi chi gestisce il
server: crea la cartella di configurazione, poi verifica aprendo
quel dominio che l'applicazione risolva l'organizzazione giusta.

## Operazioni nel pannello

1. **Dashboard** (`/tenant/admin`): punto di partenza; il
   contatore accanto a «Domini» riporta quanti domini sono
   riconosciuti.
2. **Domini** (`/tenant/admin/domains`): elenco ricercabile dei
   domini riconosciuti. La risorsa registra solo la pagina elenco:
   le icone vedi/modifica/elimina sulle righe non sono provate e
   non vanno usate su un dominio vero.
3. **Impostazioni** (`/tenant/admin/setting`, solo super-admin):
   nome del sito (obbligatorio, massimo 120 caratteri) e altezza
   del logo (obbligatoria, in `px`, `em` o `rem`, per esempio
   `2em`). Salvando si scrive `config/{tenant}/metatag.php` del
   tenant corrente.

![Pagina di accesso al pannello Tenant](assets/login.webp)

*Figura: pagina di accesso al pannello Tenant — schermata reale del 28 dicembre 2026 (`/tenant/admin/login`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

![Dashboard del pannello Tenant](assets/dashboard.webp)

*Figura: dashboard del pannello Tenant — schermata reale del 28 dicembre 2026 (`/tenant/admin`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

L'elenco completo dei domini non è illustrato: mostra i nomi
configurati su quell'istanza, che non vanno pubblicati in un
manuale. Nel [manuale utente](manuale-utente.md) c'è l'elenco
filtrato su `localhost`.

## Cosa non puoi fare da questo modulo

- Gestire utenti, login, ruoli e permessi: modulo User.
- Creare tenant, sottoscrizioni o impostazioni per tenant dal
  pannello: i modelli esistono (`Tenant`, `TenantSetting`,
  `TenantSubscription`, `DatabaseConfig`) ma non hanno schermate
  qui; piani e prezzi restano dell'applicazione.
- Applicare l'isolamento ai dati di dominio: ogni modulo applica
  il contesto tenant ai propri dati.

## Errori frequenti

- **«Il dominio non si vede»**: manca la cartella di
  configurazione, o non contiene file `.php` diretti: senza, il
  dominio non compare e il contesto non si risolve.
- **Dominio che risolve l'organizzazione sbagliata**: controllare
  la cartella `config/` corrispondente prima di toccare i dati.
- **Impostazione senza effetto**: le Impostazioni scrivono il
  `metatag.php` del tenant corrente; se sei entrato da un altro
  dominio, hai modificato un altro tenant.
- **Accesso negato**: è un problema di utente e ruoli nel modulo
  User, non di Tenant.

<a id="superadmin"></a>

## Manuale superadmin — Tenant

Il super-admin usa le stesse schermate dell'admin, più le
**Impostazioni** (`/tenant/admin/setting`): nome del sito e
altezza del logo del tenant corrente, salvati in
`config/{tenant}/metatag.php`.

![Impostazioni del tenant: nome del sito e altezza del logo](assets/impostazioni.webp)

*Figura: impostazioni del tenant: nome del sito e altezza del logo — schermata reale del 28 dicembre 2026 (`/tenant/admin/setting`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Non esiste un «passa a qualsiasi tenant e opera come lui» in
questo pannello: per lavorare su un altro tenant si entra dal suo
dominio. Le scelte di piattaforma — nuovo dominio di produzione,
strategia di isolamento, configurazioni globali in `config/` —
sono lavoro su server e codice, non funzioni del pannello.

Schermate rifatte il 28 dicembre 2026; testo ricontrollato sul codice il 28 dicembre 2026 (`origin/dev` `cfb2f05989`).
