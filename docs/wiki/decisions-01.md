# decisions-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/adr/0000-template.md`

---
status: proposed            # proposed | accepted | rejected | deprecated | superseded by NNNN
date: YYYY-MM-DD
decision-makers:
qmd: "0000 template adr MADR harness NNNN-slug"
---

<!-- File: docs/adr/NNNN-titolo-con-trattini.md · formato MADR breve (harness).
     Il basename DEVE iniziare con NNNN- (es. 0001-...). Eccezioni: README.md, INDEX.md, 0000-template.md.
     Scrivi un ADR solo se la decisione è difficile da invertire, sorprendente e frutto di un trade-off reale. -->

# <!-- Titolo: il problema risolto e la soluzione scelta -->

## Context and Problem Statement

<!-- 2-3 frasi. Chiudi con la domanda a cui la decisione risponde. -->

## Decision Drivers

- <!-- forza o vincolo che pesa sulla scelta -->

## Considered Options

- <!-- opzione 1 -->
- <!-- opzione 2 -->

## Decision Outcome

Scelta: **<!-- opzione -->**, perché <!-- driver che la giustifica -->.

### Consequences

- Buono, perché <!-- … -->
- Cattivo, perché <!-- … -->

### Confirmation

<!-- Come si controlla che il codice rispetti la decisione: un test, un controllo automatico, una voce di revisione. -->


---

## Fonte: `docs/adr/0001-module-connections-alias-default.md`

---
title: "ADR — Ogni modulo ha la sua connessione, alias della default se punta allo stesso database"
type: decision
status: accepted
created: 2026-11-24
updated: 2026-11-24
related:
  - ../../app/Providers/TenantServiceProvider.php
qmd: "connections alias default ogni connessione punta"
---

# ADR: ogni modulo ha la sua connessione, alias della default se punta allo stesso database

## Contesto

- I modelli di ogni modulo dichiarano una connessione col nome del modulo (es. `protected $connection = 'user'` in
  `Modules/User/app/Models/BaseModel.php`, `'employee'` in `Modules/Employee/app/Models/BaseModel.php`): così un'installazione
  può mettere un modulo su un database diverso solo con la config.
- Nella maggior parte delle installazioni tutti i moduli stanno sullo stesso database. Con una connessione PHP per modulo,
  una transazione che scrive su due moduli non è atomica: il commit avviene connessione per connessione.
- Domanda: come tenere la possibilità del database separato senza perdere le transazioni tra moduli?

## Driver della decisione

- Separabilità: i modelli dichiarano la connessione col nome del modulo, così un'installazione può spostare un modulo su un altro
  database con la sola config.
- Atomicità: nel caso comune tutti i moduli stanno sullo stesso database, e una transazione che scrive su due moduli deve essere
  atomica; con una connessione PHP per modulo il commit avviene connessione per connessione.
- Nessun two-phase commit: le transazioni annidate su più connessioni non danno atomicità.
- Costo di sessione: una connessione per modulo apre una sessione al database per modulo, per richiesta.

## Decisione

In `TenantServiceProvider::registerDB()`:
- `mergeModuleConnections()`: per ogni modulo attivo senza connessione dichiarata nel `database.php` del tenant, la
  connessione `<modulo in snake_case>` è una copia della default;
- `aliasModuleConnectionsToDefault()`: per quelle connessioni `DB::extend()` restituisce **la stessa istanza**
  `Connection` della default finché la config coincide (`hasSameDatabaseConfig()`, chiave `name` esclusa); una config
  diversa (dichiarata nel tenant o cambiata a runtime) apre una connessione propria.

## Alternative scartate

- Tutti i modelli sulla connessione di default: si perde la possibilità di separare un modulo (es. utenti su un database
  condiviso tra più siti).
- Una connessione per modulo senza alias: transazioni cross-modulo non atomiche e una sessione al database per modulo.
- Transazioni annidate su più connessioni: non danno atomicità (nessun two-phase commit).

## Conseguenze

- Pro: `DB::transaction()` copre scritture su più moduli; una sola sessione per richiesta nel caso comune.
- Contro: chi dichiara un modulo su un database diverso perde l'atomicità con gli altri moduli; nessuna FK tra database
  diversi (vedi l'ADR `0003-user-id-string-columns-without-cross-db-fk` del modulo Employee).

## Conferma

La decisione è rispettata finché `ModuleConnectionAliasTest` resta verde: una config di modulo uguale alla default risolve alla stessa
istanza `Connection`, una config diversa apre una connessione propria. La logica sta in
`Modules/Tenant/app/Providers/TenantServiceProvider.php` (`mergeModuleConnections()`, `aliasModuleConnectionsToDefault()`,
`hasSameDatabaseConfig()`); un modulo che dichiara una connessione propria nel `database.php` del tenant esce dall'alias per scelta
di chi configura.

## Verifica

`Modules/Tenant/tests/Feature/ModuleConnectionAliasTest.php`: config uguale → stessa istanza; config diversa → istanza
diversa (2 test verdi).


---

## Fonte: `docs/adr/0002-tenant-json-content-isolated-in-tests.md`

---
title: "ADR — Nei test i contenuti JSON del tenant si scrivono in una copia sotto storage"
type: decision
status: accepted
created: 2026-11-24
updated: 2026-11-26
related:
  - ../../app/Actions/Config/GetTenantFilePathAction.php
  - ../../app/Models/Traits/SushiToJson.php
qmd: "tenant json content isolated tests test"
module: Tenant
decision-makers: [team back office]
---

# ADR: nei test i contenuti JSON del tenant si scrivono in una copia sotto storage

## Contesto

- I modelli Sushi (`Modules/Tenant/app/Models/Traits/SushiToJson.php`) leggono e scrivono le righe in
  `config/<tenant>/database/content/<tabella>.json`: pagine, sezioni, menu sono dati del sito versionati in git.
- Ogni `Model::create()` in un test scriveva in quella cartella, e la modifica finiva nel commit.
- Senza contenuti però i test delle pagine CMS rispondevano 404 (210 test di un'installazione, docblock di
  `prepareTestingContent()`).
- Domanda: come far leggere ai test i contenuti veri senza lasciarli scrivere sui file versionati?

## Driver della decisione

- I contenuti CMS (pagine, sezioni, menu) sono dati del sito, versionati in `config/<tenant>/database/content/`: un test non deve modificarli.
- I test delle pagine devono leggere i contenuti veri: senza, 210 test rispondevano 404 (docblock di `GetTenantFilePathAction::prepareTestingContent()`).
- La protezione deve stare nell'unico punto che risolve i percorsi tenant (`GetTenantFilePathAction`), non in ogni test.
- Il risultato non deve dipendere da chi lancia i test né da un ripristino che può fallire a metà esecuzione.

## Alternative scartate

- Fixture JSON dedicate ai test: divergono dai contenuti reali, e i test delle pagine provano altro da ciò che va online.
- Ripristinare i file con git dopo i test: dipende da chi lancia i test e fallisce a metà esecuzione.
- Database in memoria per i modelli Sushi: le righe si leggono comunque dal file (`SushiToJson::getSushiRows()`).

## Decisione

`GetTenantFilePathAction::execute()`: con `app()->runningUnitTests()` e un nome che inizia con `database/content/`, il
percorso diventa `storage/framework/testing/tenant-content/<tenant>/<file>`. Una volta per processo
(`prepareTestingContent()`) la copia si svuota e si riempie dai JSON versionati; poi file o cartelle mancanti si copiano
alla prima richiesta. Le altre config del tenant (`database.php`, `xra.php`...) restano i file veri.

## Conseguenze

- Pro: `config/` non cambia mai per effetto dei test; i test vedono i contenuti versionati.
- Contro: un ramo `runningUnitTests()` nel codice di produzione; chi aggiunge un nuovo tipo di contenuto scrivibile fuori
  da `database/content/` deve estendere la regola.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Tenant/tests --group=TENANT-FILE-PATH-INV-3`: il test `keeps JSON content written by tests out of the versioned tenant config` in `Modules/Tenant/tests/Unit/Actions/Config/GetTenantFilePathActionTest.php` prova che una scrittura di test non tocca `config/`.
- Contratto: [get-tenant-file-path-action](../contracts/get-tenant-file-path-action.md), invariante `TENANT-FILE-PATH-INV-3`.
- Review: chi aggiunge un tipo di contenuto scrivibile fuori da `database/content/` estende la regola in `GetTenantFilePathAction` e aggiunge il test.


---

## Fonte: `docs/adr/0003-tenant-name-from-reversed-host.md`

---
title: "ADR — Il tenant è la cartella di config del dominio invertito"
type: decision
status: accepted
created: 2026-11-24
updated: 2026-11-26
related:
  - ../../app/Actions/GetTenantNameAction.php
  - ../../app/Actions/Config/GetTenantFilePathAction.php
qmd: "tenant name from reversed host cartella"
module: Tenant
decision-makers: [team back office]
---

# ADR: il tenant è la cartella di config del dominio invertito

## Contesto

- Lo stesso codice serve più siti; ogni sito ha la sua config (`database.php`, `xra.php`, contenuti JSON) versionata
  in `laravel/config/<percorso del tenant>/`.
- Il tenant non ha un record in database che lo identifichi a ogni richiesta: va ricavato dall'host prima che la
  connessione al database sia configurata (`TenantServiceProvider::registerDB()` legge proprio `database.php` del tenant).
- Il dibattito tra `config/<sito>.<ambiente>/` e `config/<ambiente>/<sito>/` era in `docs/tenant-config-path-philosophy-debate.md`, cancellata nel commit `7be34d6` e recuperabile con `git -C laravel/Modules/Tenant show 7be34d6^:docs/tenant-config-path-philosophy-debate.md`.
- Domanda: come si passa da host a cartella in modo deterministico, anche dietro proxy e in console?

## Driver della decisione

- Il tenant va ricavato dall'host prima che la connessione al database sia configurata: `TenantServiceProvider::registerDB()` legge il `database.php` del tenant.
- Lo stesso codice serve più siti, ciascuno con config versionata in `laravel/config/<percorso>/`: aggiungere un sito deve costare una cartella (o un symlink per un alias di dominio).
- La risoluzione deve essere deterministica anche dietro proxy e in console (`SERVER_NAME` di loopback, header `Host`, `app.url`).
- Un host imprevisto non deve produrre un percorso arbitrario: ogni parte è sluggata e la cartella deve esistere.

## Alternative scartate

- Tabella `tenants` interrogata a ogni richiesta: serve il database prima di sapere quale database usare.
- `config/<sito>.<ambiente>/`: mescola ambiente e sito, non scala su staging e produzione dello stesso sito (debate).
- Variabile d'ambiente per sito: un'installazione multi-dominio dovrebbe avere un processo per dominio.

## Decisione

`Modules/Tenant/app/Actions/GetTenantNameAction.php`:
- host = `SERVER_NAME`; se è `127.0.0.1`, `::1` o `localhost` (es. `php artisan serve`, proxy inverso) si usa l'header
  `Host` della richiesta, mai in console; altrimenti l'host di `app.url`;
- si toglie `www.`, si slugga ogni parte e si inverte: `foo.example.com` → `com/example/foo`;
- vince la prima cartella esistente tra il percorso completo e quello senza l'ultima parte; poi l'host di `app.url`;
  infine `localhost`;
- se la cartella è un symlink si restituisce il percorso reale rispetto a `config/`, perché le chiavi di config caricate
  da Laravel usano quello.
Ogni file del tenant si raggiunge con `GetTenantFilePathAction` (`config/<tenant>/<file>`), che rifiuta percorsi assoluti,
`..` e byte NUL.

## Conseguenze

- Pro: aggiungere un sito = aggiungere una cartella (o un symlink per un alias di dominio).
- Contro: l'host decide quale config si carica; un host non previsto ricade su `app.url` o `localhost`, mai su un
  percorso arbitrario (i nomi sono sluggati).
- Debito: `Modules/Xot/app/Actions/Config/GetTenantConfigPathAction.php` duplica `Config/GetTenantConfigPathAction` di
  questo modulo.

## Stato attuale

Il codice di oggi segue la decisione, con due scarti trovati leggendolo il 2026-11-26 (Pest non eseguito):

- `tests/Unit/Actions/GetTenantNameActionTest.php` (righe 9 e 18) si aspetta `com/example/myapp`, ma né `laravel/config/com/example/myapp` né `laravel/config/com/example` esistono (`resolveFromParts` richiede la cartella): con il codice attuale il risultato ripiega sull'host di `app.url` e infine su `localhost`, mai su `com/example/myapp`. Il test va riscritto con cartelle temporanee, come fa `tests/Unit/TenantGapsCoverageTest.php`.
- Con host vuoto (`app.url` vuoto e nessun `SERVER_NAME`) `buildConfigPath` dà la cartella `config/` stessa e il nome risolto è stringa vuota invece di `localhost` (`GetTenantNameAction::tenantNameFromPath`/`logicalTenantName`). Limite annotato in [get-tenant-name-action](../contracts/get-tenant-name-action.md).

## Conferma

- `cd laravel && vendor/bin/pest Modules/Tenant/tests --group=TENANT-FILE-PATH-INV-2`: nome file con traversal rifiutato (`tests/Feature/TenantConfigIsolationTest.php`, `tests/Unit/Actions/Config/GetTenantFilePathActionTest.php`).
- `cd laravel && vendor/bin/pest Modules/Tenant/tests --group=TENANT-NAME-INV-2` e `--group=TENANT-NAME-INV-3`: host `www.foo.example.com` risolto su `com/example` (parti accorciate) e ripiego su `app.url` (`tests/Unit/TenantGapsCoverageTest.php`).
- `tests/Feature/TenantConfigIsolationTest.php`, test `rejects malicious server name with path traversal`: un host con `../` ricade su `localhost` (nessun group).
- Contratti: [get-tenant-name-action](../contracts/get-tenant-name-action.md), [get-tenant-file-path-action](../contracts/get-tenant-file-path-action.md).


---

## Fonte: `docs/adr/README.md`

---
title: "ADR — modulo Tenant"
type: index
tags: [adr, decisioni, tenant, multi-sito]
created: 2026-11-18
updated: 2026-12-08
qmd: "architecture decision records tenant metodo harness formato adr decisione contesto alternative scartate"
---

# ADR del modulo Tenant

Il **perche'** delle scelte di questo pacchetto: una decisione per file, con le alternative scartate.

Leggili prima di toccare `GetTenantNameAction`, `GetTenantFilePathAction`, `TenantServiceProvider::registerDB()` o i
trait Sushi.

## Metodo

Scrivere un ADR solo per una scelta difficile da invertire, sorprendente o fondata su un trade-off reale. Un ADR deve rendere leggibili contesto, driver, alternative, decisione, conseguenze e una conferma ripetibile; non è un diario né una spiegazione retroattiva inventata.

Le decisioni vanno verificate contro codice e test correnti. Una modifica sostanziale crea un nuovo ADR e collega il precedente come superseded/deprecated.

## Formato

Il nome del file e' `NNNN-argomento-in-kebab-case.md`, senza date (la data sta nella frontmatter); eccezioni: `README.md`, `index.md`, `0000-template.md`.
Regole: `Modules/Xot/docs/rules/action-behavioral-contract.md`. Template: [0000-template.md](decisions-01.md).

```markdown
---
title: "ADR — <decisione in una riga>"
type: decision
status: accepted | superseded | deprecated
created: AAAA-MM-GG
updated: AAAA-MM-GG
decision-makers: [team back office]
issues: []
---

# ADR: <decisione>

## Contesto
Fatti e vincoli che hanno reso necessaria la scelta (misure, norme, policy, incidenti).

## Driver della decisione
Le forze che pesano sulla scelta, in elenco; ogni voce verificabile nel codice o in un documento del repo.

## Alternative scartate
Ogni alternativa seria, con il motivo per cui non è stata scelta.

## Decisione
Cosa si fa, in concreto, e dove sta nel codice.

## Conseguenze
Pro, contro, debito che resta, cosa misurare. Chi cambia la decisione scrive un nuovo ADR e segna questo `superseded`.

## Conferma
Test (percorso e, se c'è, `--group`), comando eseguibile da `laravel/` o regola di review che falliscono se la decisione viene violata. Se non esiste una conferma automatica: «Nessuna conferma automatica oggi; proposta: …». Se il codice contraddice la decisione, prima di Conferma c'è `## Stato attuale`.
```

## Decisioni

| ADR | Stato | Perché | Conferma |
|---|---|---|---|
| [0001-module-connections-alias-default](decisions-01.md) | accepted | Ogni modulo ha la sua connessione, alias della default se punta allo stesso database (transazioni tra moduli atomiche). | Sì: `Modules/Tenant/tests/Feature/ModuleConnectionAliasTest.php` |
| [0002-tenant-json-content-isolated-in-tests](decisions-01.md) | accepted | Nei test i JSON del tenant si scrivono in una copia sotto `storage/`, mai in `config/`. | Sì: `--group=TENANT-FILE-PATH-INV-3` |
| [0003-tenant-name-from-reversed-host](decisions-01.md) | accepted | Il tenant è la cartella di config del dominio invertito, risolta da host, `app.url` e symlink. | Sì: `--group=TENANT-FILE-PATH-INV-2`, `TENANT-NAME-INV-2`, `TENANT-NAME-INV-3` |

Elenco con stato: index.md.

## Stato di copertura

ADR: 3. Con conferma automatica (test o comando eseguibile da `laravel/`): 3. ADR 0003 ha una sezione «Stato attuale» con due scarti tra decisione e codice/test.

## Backlog

- Riscrivere `tests/Unit/Actions/GetTenantNameActionTest.php` con cartelle di config temporanee (ADR 0003, «Stato attuale»).
- `0000-template.md` è il modello, non una decisione.

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Tenant** (repository Git `module_tenant_fila5`, potenzialmente indipendente). Ogni decisione su codice, dominio o tema di questo package sta in questa cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, difficile da invertire, con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice e non sostituire quelli esistenti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](contracts-01.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.


---

## Fonte: `docs/adr/index.md`

---
title: "Indice degli ADR — Tenant"
type: index
module: Tenant
status: active
updated: 2026-11-26
---

# Indice degli ADR — Tenant

| ADR | Stato | Perché | Conferma |
|---|---|---|---|
| [0001-module-connections-alias-default](decisions-01.md) | accepted | Ogni modulo ha la sua connessione, alias della default se punta allo stesso database (transazioni tra moduli atomiche). | Sì: `Modules/Tenant/tests/Feature/ModuleConnectionAliasTest.php` |
| [0002-tenant-json-content-isolated-in-tests](decisions-01.md) | accepted | Nei test i JSON del tenant si scrivono in una copia sotto `storage/`, mai in `config/`. | Sì: `--group=TENANT-FILE-PATH-INV-3` |
| [0003-tenant-name-from-reversed-host](decisions-01.md) | accepted | Il tenant è la cartella di config del dominio invertito, risolta da host, `app.url` e symlink. | Sì: `--group=TENANT-FILE-PATH-INV-2`, `TENANT-NAME-INV-2`, `TENANT-NAME-INV-3` |

Formato e regole: [README](decisions-01.md).
