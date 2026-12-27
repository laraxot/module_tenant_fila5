# contracts-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/contracts/README.md`

---
status: active
title: "Contratti — modulo Tenant"
type: index
tags: [contracts, actions, interfaces, tenant]
created: 2026-11-18
updated: 2026-12-08
qmd: "contratti tenant metodo harness contratto comportamento action input output invarianti effetti collaterali"
---

# Contratti del modulo Tenant

Cosa promette la superficie pubblica di questo pacchetto: le Action che scrivono dati, chiamano servizi esterni o hanno
effetti collaterali, e le interfacce (`app/Contracts`). Un contratto descrive una singola operazione pubblica e il suo
comportamento osservabile, inclusi errori e non-goals, senza trasformare ogni metodo interno in un contratto.

Leggili prima di scrivere in `config/<tenant>/` o di toccare le Action `Config/*` e `Json/*`.

## Contratto di comportamento di un'Action

Ogni invariante ha un ID stabile nel formato `TENANT-<AREA>-INV-N`; il test Pest corrispondente usa lo stesso ID come group.
Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`.

Un file per Action, nome in kebab-case della classe (`create-ticket-action.md`), frontmatter `type: contract` e
`action: <FQCN>`, e queste sei sezioni nell'ordine:

```markdown
## Input
## Output
## Invarianti
## Effetti collaterali
## Errori
## Non fa
```

Il docblock dell'Action rimanda al file con il marker `@contract docs/contracts/<file>.md`.
Contratto, codice e test cambiano nello stesso commit.

## Contratti

Verificato il 2026-12-08: in `docs/contracts/` ci sono solo i file qui collegati. Le voci senza link restano come inventario (sono citate
da `@contract` nel codice); il testo di quei contratti non è in cartella e si recupera dalla storia Git del modulo.

- `GetTenantNameAction` (`get-tenant-name-action.md`) — risolve il nome del tenant corrente dall'host; da qui dipende l'isolamento di tutti i file tenant (5 invarianti, 2 dimostrate).
- `GetTenantFilePathAction` (`get-tenant-file-path-action.md`) — percorso assoluto di un file tenant, con difesa da path traversal e isolamento dei JSON nei test (3 invarianti, 3 dimostrate).
- `SaveTenantConfigAction` (`save-tenant-config-action.md`) — fonde dati nuovi nel file di config del tenant e lo riscrive (file versionato del sito) (4 invarianti, 3 dimostrate).
- `CreateJsonFileByRecordAction` (`create-json-file-by-record-action.md`) — aggiunge al JSON del tenant la riga di un record Sushi in creazione (3 invarianti, 2 dimostrate).
- `UpdateJsonFileByRecordAction` (`update-json-file-by-record-action.md`) — sostituisce nel JSON del tenant la riga di un record Sushi in aggiornamento (4 invarianti, 1 dimostrate).
- `DeleteJsonFileByRecordAction` (`delete-json-file-by-record-action.md`) — rimuove dal JSON del tenant la riga di un record Sushi in cancellazione (3 invarianti, 0 dimostrate).
- `GetEnteDataAction` (`get-ente-data-action.md`) — legge `config('ente')` e restituisce i dati dell'ente già normalizzati e validati per il front office (6 invarianti, 6 dimostrate).
- [GetTenantConfigValueAction](contracts-01.md) — valore di config con i valori del tenant sovrapposti a quelli base (4 invarianti, 3 dimostrate).
- [GetTenantModelClassAction](contracts-01.md) — risolve la classe di un model dal nome, usando la morph map del tenant e persistendola se manca (5 invarianti, 3 dimostrate).
- [GetTenantModelInstanceAction](contracts-01.md) — istanza nuova del model risolto dal nome (2 invarianti, 0 dimostrate).
- `GetTenantConfigArrayAction` (`get-tenant-config-array-action.md`) — legge un file di config del tenant come array, senza errori (3 invarianti, 0 dimostrate).
- `GetTenantConfigNamesAction` (`get-tenant-config-names-action.md`) — elenca i file `.php` di config del tenant corrente (2 invarianti, 2 dimostrate).
- `GetTenantConfigPathAction` (`get-tenant-config-path-action.md`) — prefissa una chiave di config con il percorso del tenant in notazione a punti (2 invarianti, 1 dimostrate).
- `GetTenantModulesAction` (`get-tenant-modules-action.md`) — elenca i moduli abilitati nel `modules_statuses.json` del tenant (2 invarianti, 0 dimostrate).
- `GetDomainsArrayAction` (`get-domains-array-action.md`) — elenca i domini dei tenant scansionando le cartelle di `config_path()` (3 invarianti, 2 dimostrate).
- `GetLocalizedMarkdownPathAction` (`get-localized-markdown-path-action.md`) — percorso del markdown del tenant nella lingua corrente, con ripiego sul file senza lingua (4 invarianti, 3 dimostrate).
- `TranslateTenantKeyAction` (`translate-tenant-key-action.md`) — traduce una chiave dai file di lingua del tenant (3 invarianti, 1 dimostrate).
- `FilterConfigStringKeysAction` (`filter-config-string-keys-action.md`) — tiene solo le voci con chiave stringa di un array di config (3 invarianti, 0 dimostrate).
- `MergeRecursiveStringKeyConfigAction` (`merge-recursive-string-key-config-action.md`) — fonde più array di config tenendo solo le chiavi stringa (2 invarianti, 0 dimostrate).

- index — registro operativo: operazione, classe, invarianti, copertura, comando.

## Stato di copertura

Contratti: 19. Invarianti: 63, dimostrate da un test `->group('<ID>')`: 32 (conteggio del 2026-11-26 con `rg "group\(" tests`). Le altre portano «— (non dimostrato)» nella colonna Group.

## Backlog contract

Al 2026-11-26 nessuno: tutte le 19 Action con `@contract` in `app/Actions` avevano un contratto (per i file presenti oggi vedi la nota in «Contratti»). L'alias `ResolveTenantConfigValueAction` è stato tolto il 2026-12-22: resta solo `GetTenantConfigValueAction`.

## Backlog test

Invarianti senza test con group (da scrivere o da annotare quando un test esistente le prova davvero):

- `TENANT-NAME-INV-1` (get-tenant-name-action)
- `TENANT-NAME-INV-4` (get-tenant-name-action)
- `TENANT-NAME-INV-5` (get-tenant-name-action)
- `TENANT-CONFIG-SAVE-INV-4` (save-tenant-config-action)
- `TENANT-JSON-CREATE-INV-3` (create-json-file-by-record-action)
- `TENANT-JSON-UPDATE-INV-2` (update-json-file-by-record-action)
- `TENANT-JSON-UPDATE-INV-3` (update-json-file-by-record-action)
- `TENANT-JSON-UPDATE-INV-4` (update-json-file-by-record-action)
- `TENANT-JSON-DELETE-INV-1` (delete-json-file-by-record-action)
- `TENANT-JSON-DELETE-INV-2` (delete-json-file-by-record-action)
- `TENANT-JSON-DELETE-INV-3` (delete-json-file-by-record-action)
- `TENANT-CONFIG-VALUE-INV-3` (get-tenant-config-value-action)
- `TENANT-MODEL-CLASS-INV-1` (get-tenant-model-class-action)
- `TENANT-MODEL-CLASS-INV-5` (get-tenant-model-class-action)
- `TENANT-MODEL-INST-INV-1` (get-tenant-model-instance-action)
- `TENANT-MODEL-INST-INV-2` (get-tenant-model-instance-action)
- `TENANT-CFG-ARR-INV-1` (get-tenant-config-array-action)
- `TENANT-CFG-ARR-INV-2` (get-tenant-config-array-action)
- `TENANT-CFG-ARR-INV-3` (get-tenant-config-array-action)
- `TENANT-CFG-PATH-INV-2` (get-tenant-config-path-action)
- `TENANT-MODULES-INV-1` (get-tenant-modules-action)
- `TENANT-MODULES-INV-2` (get-tenant-modules-action)
- `TENANT-DOMAINS-INV-1` (get-domains-array-action)
- `TENANT-MD-INV-4` (get-localized-markdown-path-action)
- `TENANT-TRANS-INV-2` (translate-tenant-key-action)
- `TENANT-TRANS-INV-3` (translate-tenant-key-action)
- `TENANT-FILTER-INV-1` (filter-config-string-keys-action)
- `TENANT-FILTER-INV-2` (filter-config-string-keys-action)
- `TENANT-FILTER-INV-3` (filter-config-string-keys-action)
- `TENANT-MERGE-INV-1` (merge-recursive-string-key-config-action)
- `TENANT-MERGE-INV-2` (merge-recursive-string-key-config-action)

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Tenant** (repository Git `module_tenant_fila5`, potenzialmente indipendente). I contratti restano accanto alle Action, interfacce o superfici di questo package: root e Xot definiscono lo standard, non copiano le promesse. Il formato dei contratti è quello descritto sopra. Ogni ID di invariante è stabile e punta a un `->group('<ID>')` Pest effettivo, oppure è segnato `non dimostrata`; senza classe PHP non si inventano Action o contratti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [standard di authoring Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/contracts/contract-authoring-standard.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [ADR del package](decisions-01.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie dei contratti.


---

## Fonte: `docs/contracts/_template.md`

---
type: contract
status: proposed
action: <FQCN>
qmd: "template operazione contratto comportamento tenant"
---

# <operazione> — contratto comportamentale

Classe o superficie: `<FQCN>`  
Riferimento nel codice: `@contract docs/contracts/<file>.md`

## Input

- <input e validazione>

## Output

- <risultato osservabile>

## Invarianti

| ID | Regola | Verifica |
|---|---|---|
| `TENANT-<AREA>-INV-1` | <regola che deve restare vera> | <test o controllo ripetibile> |

Gli ID sono stabili: un test Pest li usa come `group` (`--group=TENANT-<AREA>-INV-1`).

## Effetti collaterali

- <scritture, eventi, chiamate esterne o nessuno>

## Errori

- `<eccezione/status>` — <condizione>

## Non fa

- <confine esplicito del contratto>


---

## Fonte: `docs/contracts/get-ente-data-action.md`

---
title: "Contratto — GetEnteDataAction"
type: contract
action: "Modules\\Tenant\\Actions\\Ente\\GetEnteDataAction"
module: Tenant
status: accepted
created: 2026-11-24
updated: 2026-11-26
---

# GetEnteDataAction

Dati dell'ente (nome, indirizzo, contatti, DPO, social) per header, footer e pagine legali di Sixteen
(`Themes/Sixteen/resources/views/components/sections/footer/v1.blade.php`, `.../blocks/partials/dc-contacts.blade.php`).
I valori finiscono in `href` `tel:`/`mailto:`/link esterni: la validazione qui evita link malformati e URL pericolosi. Sorgente: `app/Actions/Ente/GetEnteDataAction.php`.

## Input

- `?string $locale`: lingua per i testi; se assente la lingua corrente dell'app.

## Output

- `EnteData`: testi, `pec`, `email`, `dpo_email`, `phone`, `toll_free`, `region_url`, `social` (lista di `{network, label, url, icon}`) e `logo`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TENANT-ENTE-INV-1 | Un valore mancante o non valido vale stringa vuota, mai un segnaposto. Se cade, il footer mostra contatti inventati. | `TENANT-ENTE-INV-1` |
| TENANT-ENTE-INV-2 | Per i testi per lingua vale: lingua richiesta, poi `app.fallback_locale`, poi il primo valore stringa (`text()`). | `TENANT-ENTE-INV-2` |
| TENANT-ENTE-INV-3 | Il telefono è valido se, tolti spazi, punti, trattini, parentesi e barre, resta `+?` seguito da 3-15 cifre; il valore restituito è l'originale, non ripulito (`phone()`). | `TENANT-ENTE-INV-3` |
| TENANT-ENTE-INV-4 | Email, PEC e email DPO devono superare una regex ASCII semplice e `FILTER_VALIDATE_EMAIL`: niente `?`, `&`, `%` che in un `mailto:` aggiungerebbero parametri (`email()`). | `TENANT-ENTE-INV-4` |
| TENANT-ENTE-INV-5 | Un URL è valido solo se `http` o `https`, con host, senza spazi, virgolette, `<>`, backslash o caratteri di controllo (`url()`). | `TENANT-ENTE-INV-5` |
| TENANT-ENTE-INV-6 | Un social è incluso solo se la rete è in `SOCIAL_NETWORKS` e l'URL è valido; l'icona è `it-<rete>`; senza etichetta vale il nome di default (`social()`). | `TENANT-ENTE-INV-6` |
| TENANT-ENTE-INV-7 | Il logo è un percorso del sito (`/…`, non `//…`) o un URL valido per INV-5; altro vale stringa vuota (`logo()`). Il percorso evita richieste a siti terzi dalle pagine dell'ente. | `TENANT-ENTE-INV-7` |
## Effetti collaterali

- Nessuno: legge `config('ente')` e la lingua corrente. Nessuna scrittura, cache o chiamata esterna.

## Errori

- Nessuna eccezione propria: `Safe\parse_url` è dentro `try`/`catch Throwable` e ripiega su stringa vuota.

## Non fa

- Non verifica che gli URL siano raggiungibili e non normalizza il telefono nel formato internazionale.


---

## Fonte: `docs/contracts/get-tenant-config-value-action.md`

---
title: "Contratto — GetTenantConfigValueAction"
type: contract
action: "Modules\\Tenant\\Actions\\Config\\GetTenantConfigValueAction"
module: Tenant
status: accepted
created: 2026-11-25
updated: 2026-11-26
---

# GetTenantConfigValueAction

Risolve una chiave di config fondendo il gruppo base (`config('<gruppo>')`) con quello del tenant (`config('<tenant con . >.<gruppo>')`); i valori
del tenant prevalgono. Funziona uguale in web, console, coda e scheduler. Fino al 2026-12-11 esisteva l'alias `ResolveTenantConfigValueAction`, che delegava qui; rimosso (issue #320). Sorgente: `app/Actions/Config/GetTenantConfigValueAction.php`.

## Input

- `string $key`: chiave con notazione a punti; il primo segmento è il gruppo.
- `string|int|array|null $_default`: valore passato a `config()` se la chiave manca.

## Output

- `float|int|string|array|null`: valore risolto.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TENANT-CONFIG-VALUE-INV-1 | Chiave vuota o gruppo vuoto lancia `Exception` prima di leggere config o tenant. | `TENANT-CONFIG-VALUE-INV-1` |
| TENANT-CONFIG-VALUE-INV-2 | Il gruppo è fuso con `<tenant>.<gruppo>` (`array_replace_recursive`) e i valori del tenant prevalgono. Se cade, un ente vede la config di un altro o quella base. | `TENANT-CONFIG-VALUE-INV-2` |
| TENANT-CONFIG-VALUE-INV-3 | Un valore che non è numerico, stringa, array o `null` (bool, oggetto) lancia `Exception`. | — (non dimostrato) |
| TENANT-CONFIG-VALUE-INV-4 | Chiave assente = `$_default`, passato a `config()`. | `TENANT-CONFIG-VALUE-INV-4` |
## Effetti collaterali

- `Config::set($group, $mergeConf)` sostituisce in memoria l'intero gruppo per il resto del processo: la config base di quel gruppo resta modificata anche per chi non è tenant-aware. Non scrive su disco.
- Legge la config base e quella del tenant, e il nome tenant da `GetTenantNameAction`.

## Errori

- `Exception` generica con messaggio `[riga][classe]` nei casi INV-1 e INV-3.

## Non fa

- Non crea né modifica file.
- Limite noto: un valore `null` già presente nella config non viene sostituito dal default (comportamento di `Arr::get`, `vendor/laravel/framework/src/Illuminate/Collections/Arr.php`).
- Limite noto: i messaggi delle eccezioni sono tecnici (`[riga][classe]`), non tradotti.


---

## Fonte: `docs/contracts/get-tenant-model-class-action.md`

---
title: "Contratto — GetTenantModelClassAction"
type: contract
action: "Modules\\Tenant\\Actions\\Models\\GetTenantModelClassAction"
module: Tenant
status: accepted
created: 2026-11-25
updated: 2026-11-26
---

# GetTenantModelClassAction

Da un nome di model (`ticket`, `tickets`) alla classe. Usa la `morph_map` del tenant; se il nome non c'è, scansiona i moduli abilitati e
scrive la coppia nella `morph_map` del tenant. Sorgente: `app/Actions/Models/GetTenantModelClassAction.php`.

## Input

- `string $name`: nome del model, al singolare o al plurale.

## Output

- `class-string` (`string`): FQCN del model.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TENANT-MODEL-CLASS-INV-1 | Il nome è normalizzato con `Str::snake(Str::singular(...))` prima della ricerca. | — (non dimostrato) |
| TENANT-MODEL-CLASS-INV-2 | Se `morph_map.<name>` è in config, viene restituito senza scansionare i moduli. | `TENANT-MODEL-CLASS-INV-2` |
| TENANT-MODEL-CLASS-INV-3 | Se il nome non è in `morph_map`, la scansione dei moduli abilitati trova la classe e la coppia viene persistita nella `morph_map` del tenant. | `TENANT-MODEL-CLASS-INV-3` |
| TENANT-MODEL-CLASS-INV-4 | Un nome sconosciuto lancia `Exception('model unknown [...]')` e non scrive nulla. | `TENANT-MODEL-CLASS-INV-4` |
| TENANT-MODEL-CLASS-INV-5 | Un valore di `morph_map` che non è stringa lancia `Exception`. | — (non dimostrato) |
## Effetti collaterali

- Nell'ordine: legge la config (`GetTenantConfigValueAction`), eventualmente scansiona i moduli (`Module::allEnabled`, `GetAllModelsByModuleNameAction`) e scrive `config/<tenant>/morph_map.php` con `SaveTenantConfigAction`. Nessuna transazione, evento o coda.

## Errori

- `Exception('model unknown [...]')` per nomi sconosciuti (INV-4); `Exception` generica per valori non stringa (INV-5).

## Non fa

- Non istanzia il model (vedi `GetTenantModelInstanceAction`) e non verifica che la classe estenda `Model`: solo `class_exists`.
- Limite noto: se più moduli dichiarano lo stesso nome vince l'ultimo per `array_merge`, in silenzio, e quella scelta viene persistita nella config del tenant.


---

## Fonte: `docs/contracts/get-tenant-model-instance-action.md`

---
title: "Contratto — GetTenantModelInstanceAction"
type: contract
action: "Modules\\Tenant\\Actions\\Models\\GetTenantModelInstanceAction"
module: Tenant
status: accepted
created: 2026-11-25
updated: 2026-11-26
---

# GetTenantModelInstanceAction

Sorgente: `app/Actions/Models/GetTenantModelInstanceAction.php`.

## Input

- `string $name`: come per `GetTenantModelClassAction`.

## Output

- `Model`: istanza nuova, creata con `app()`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TENANT-MODEL-INST-INV-1 | La classe è quella di `GetTenantModelClassAction`, istanziata dal container. | — (non dimostrato) |
| TENANT-MODEL-INST-INV-2 | Il risultato è un `Model`, altrimenti `Assert::isInstanceOf` lancia. | — (non dimostrato) |
## Effetti collaterali

- Quelli di `GetTenantModelClassAction` (possibile scrittura della `morph_map`). Nessuna scrittura diretta, nessuna query.

## Errori

- Le eccezioni di `GetTenantModelClassAction` si propagano; `Assert::isInstanceOf` lancia se la classe non è un `Model`.

## Non fa

- Non carica record dal database.


---

## Fonte: `docs/contracts/index.md`

---
title: "Indice operativo dei contratti — Tenant"
type: index
module: Tenant
status: active
updated: 2026-12-24
---

# Indice operativo dei contratti — Tenant

Registro generato dai contratti presenti in questa cartella (ADR 0012 di Xot). Copertura = invarianti con `->group('<ID>')` in `tests/` del modulo, contate il 2026-11-26. Comandi da `laravel/`; un gruppo = una promessa: `vendor/bin/pest Modules/Tenant/tests --group=<ID>`.

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| Risoluzione del tenant dall'host | [get-tenant-name-action](get-tenant-name-action.md) | `Modules\Tenant\Actions\GetTenantNameAction` | TENANT-NAME-INV-1..5 | non coperto | `vendor/bin/pest --group=TENANT-NAME-INV-1` (idem -2..-5) |
| Percorso file del tenant (anti-traversal) | [get-tenant-file-path-action](get-tenant-file-path-action.md) | `Modules\Tenant\Actions\Config\GetTenantFilePathAction` | TENANT-PATH-INV-1..3 | non coperto | `vendor/bin/pest --group=TENANT-PATH-INV-1` (idem -2, -3) |
| Salvataggio config tenant | [save-tenant-config-action](save-tenant-config-action.md) | `Modules\Tenant\Actions\Config\SaveTenantConfigAction` | TENANT-SAVE-INV-1..4 | non coperto | `vendor/bin/pest --group=TENANT-SAVE-INV-1` (idem -2..-4) |

Marker `@contract` nel docblock: mancante (fuori scope docs) in tutte e tre le Action.

Invarianti senza un test individuato: `TENANT-NAME-INV-4`, `TENANT-SAVE-INV-4`.

## Backlog contract

Action ad alto rischio senza contract (`laravel/Modules/Tenant/app/Actions/`):

- `Json/CreateJsonFileByRecordAction.php`, `Json/UpdateJsonFileByRecordAction.php`, `Json/DeleteJsonFileByRecordAction.php` (scrivono e cancellano file di contenuto)
- `Config/GetTenantConfigValueAction.php` (overlay della config; vedi ADR `tenant-config-is-resolved-by-action`)
- `Models/ResolveTenantModelClassAction.php` (usa `SaveTenantConfigAction` e la morph map del tenant)
- `Modules/GetTenantModulesAction.php`, `Config/GetTenantConfigPathAction.php`

Totale Action in `app/Actions`: 19 file `.php`. Contract formali: 3.

## Altre voci

- [get-ente-data-action](contracts-01.md)
- [get-tenant-config-value-action](contracts-01.md)
- [get-tenant-model-class-action](contracts-01.md)
- [get-tenant-model-instance-action](contracts-01.md)
- e il template [_template.md](contracts-01.md). Il comportamento legacy e' documentato cosi'
