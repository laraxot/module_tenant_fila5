# Manuale admin — Tenant

## Scopo

L'admin di piattaforma è l'unico ruolo che interagisce davvero
con Tenant: gestisce l'anagrafica dei tenant e dei loro domini,
le impostazioni per tenant e le sottoscrizioni, in modo che ogni
organizzazione lavori isolata sulle proprie configurazioni.

Modelli reali del modulo: `Tenant`, `TenantDomain`, `Domain`,
`TenantSetting`, `TenantSubscription`, `DatabaseConfig`.
Configurazioni collegate: `config/database.php`,
`config/modules.php`, `config/metatag.php`. Action dedicate a
domini, configurazione, traduzioni e moduli in `app/Actions/`.

## Accesso

1. Entrare nel pannello Filament di amministrazione dichiarato in
   `module.json`:
   `Modules\Tenant\Providers\Filament\AdminPanelProvider`
   (l'URL esatto del pannello dipende dalla base ospite: da
   confermare in app).
2. Le credenziali e il diritto di accesso al pannello sono gestiti
   dal modulo User (Tenant richiede Xot, User e UI in
   `module.json`): senza un utente con i permessi giusti in User,
   Tenant da solo non fa entrare nessuno.
3. In `app/Filament` esistono `Forms`, `Pages` e `Resources`:
   le voci di menu reali vanno confermate in app, perché i nomi
   esatti delle singole Resource non sono stati verificati
   (rate limit GitHub durante la stesura di questo manuale).

## Operazioni passo passo

Etichette di schermata «da confermare in app»: i nomi dei modelli
sono reali, le diciture esatte dei pulsanti vanno lette
nell'interfaccia (`lang/it` non ancora verificato).

### Creare un tenant

1. Aprire la Resource dei tenant (`Tenant`) nel pannello Admin.
2. Creare il record con i dati anagrafici dell'organizzazione.
3. Salvare e verificare che compaia nell'elenco.

### Associare un dominio

1. Aprire la gestione domini (`Domain` / `TenantDomain`).
2. Creare o selezionare il dominio e associarlo al tenant.
3. Verificare che aprendo quel dominio l'applicazione risolva il
   tenant giusto (è il dominio che determina il contesto).

### Impostazioni per tenant

1. Aprire le impostazioni (`TenantSetting`) del tenant.
2. Modificare solo i valori previsti per quel tenant; i default
   di piattaforma stanno in `config/` (`database.php`,
   `modules.php`, `metatag.php`).
3. Salvare e ricontrollare l'effetto dal dominio del tenant.

### Sottoscrizioni

1. Aprire le sottoscrizioni (`TenantSubscription`) del tenant.
2. Verificare/aggiornare lo stato della sottoscrizione.
   Piani e policy commerciali restano dell'applicazione ospite:
   qui sta la struttura, non l'offerta commerciale.

### Configurazione database per tenant

`DatabaseConfig` e `config/database.php` definiscono la
configurazione database per tenant. La strategia di isolamento
attiva va verificata in ciascuna base che monta il modulo: non
assumere che sia la stessa ovunque.

## Cosa non può fare (da questo modulo)

- Gestire utenti, login, ruoli e permessi: modulo User.
- Decidere branding, piani e prezzi: applicazione ospite.
- Applicare l'isolamento ai dati di dominio: ogni modulo applica
  il contesto tenant ai propri dati.
- Nel modulo non esiste `app/Policies`: i controlli di accesso
  alle Resource vanno verificati nella base ospite / modulo User,
  non dati per scontati qui.

## Errori frequenti

- **Tenant creato ma «non si vede»** — manca l'associazione del
  dominio (`TenantDomain`): senza dominio il contesto non si
  risolve.
- **Dominio che punta al tenant sbagliato** — controllare
  l'associazione in `TenantDomain` prima di toccare i dati.
- **Impostazione modificata senza effetto** — verificare se il
  valore letto è quello di `TenantSetting` o il default in
  `config/` della base ospite.
- **Accesso al pannello negato** — è un problema di utente/ruoli
  nel modulo User, non di Tenant.
- **Versione PHP incoerente nei documenti** — `module.json`
  dichiara PHP `^8.3`, il badge del README in repo indica `^8.4`:
  da allineare (vedi errori nel report).

## Screenshot da catturare

Da catturare quando l'app gira, ruolo: admin di piattaforma,
dati: un tenant di prova con dominio di prova (mai dati reali di
un cliente).

1. Pannello Admin — elenco tenant (`Tenant`) con il tenant di prova.
2. Form di creazione/modifica tenant.
3. Elenco/associazione domini (`Domain`, `TenantDomain`) per il
   tenant di prova.
4. Impostazioni per tenant (`TenantSetting`).
5. Sottoscrizioni (`TenantSubscription`) del tenant di prova.
6. Eventuale schermata `DatabaseConfig`, se esposta in pannello
   (da confermare: se non esiste, non inventarla).
7. Menu del pannello con le voci Tenant visibili, per fissare
   nomi ed etichette reali in italiano.
