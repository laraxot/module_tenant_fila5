---
created: 2026-12-24
updated: 2026-12-24
title: "Il modello Tenant legge la tabella vera, e i suoi test girano dentro l'applicazione"
type: story
status: review
date: 2026-12-24
module: Tenant
related:
  - ./0009-sushi-connection-by-name.story.md
  - ../wiki/concepts/testing.md
qmd: "bmad story tenant connessione user tabella tenants sushi json getNextId test legati testcase"
---

# Il modello Tenant legge la tabella vera, e i suoi test girano dentro l'applicazione

Issue: [#1310](https://github.com/quaeris-tv/base_quaeris_fila5/issues/1310) · corsia `claude-wsl-verifica`.

## Context and Problem Statement

La suite di Tenant aveva 122 test rossi su 300. Sedici file avevano perso con una sincronizzazione la riga che li lega al
`TestCase` del modulo (messa da #227): giravano senza applicazione, il primo modello si fermava a meta' avvio e faceva
fallire tutti quelli dopo di lui. Quali rossi restano veri dopo averli rilegati, e dove si correggono?

## Decision Drivers

- La tabella `tenants` la creano le migrazioni di User, sulla connessione `user`.
- Tenant non dipende dal codice di User: le classi arrivano da `XotData`.
- Un campo dichiarato nel modello ma assente in tabella da' errore al primo salvataggio.

## Considered Options

1. Creare una tabella `tenants` anche sulla connessione `tenant`.
2. Far leggere al modello la tabella che esiste, e togliere i campi che nessuna migrazione crea.

## Decision Outcome

Scelta: **2**. La 1 darebbe due elenchi di tenant diversi.

| Difetto | Correzione |
|---|---|
| `Tenant` cercava la tabella sulla connessione `tenant`, dove non esiste | connessione `user` |
| `Tenant::users()` usava `users.tenant_id`, colonna che non c'e' | relazione molti a molti con la pivot `TenantUser` |
| nove campi di `Tenant` e sei di `TenantDomain` senza colonna | tolti |
| `SushiToJson::getNextId()` contava la posizione: con le righe 1 e 3 rispondeva 2 | conta gli id; la creazione usa lo stesso metodo |
| senza `app.url` il nome del tenant era vuoto | `localhost`, come negli altri casi |
| `TenantFactory` con tre nomi e slug unico in tabella | nome sempre diverso |
| memoria e importo degli abbonamenti tornavano come testo (`'50.00'`) | cast numerico |
| il modello di prova trattava l'autore come numero, ma gli utenti hanno id UUID | testo, come `BaseModel` |
| le righe scritte su `user` restavano tra un test e l'altro | anche `user` in transazione |

I test che guardavano metodi privati tolti l'8 ottobre ora provano il comportamento. Quattro test sono stati tolti perche'
descrivevano funzioni che non esistono: tre salvavano un dominio in `TenantDomain`, che legge le cartelle di
configurazione in memoria e non salva niente, uno usava `last_activity_at`. Quello sull'accesso concorrente si aspettava
un'unione dei salvataggi che il codice non ha mai fatto: ora dice che chi salva per ultimo decide il contenuto del file.

### Consequences

- Buono: `Tenant` di questo modulo e quello di User vedono le stesse righe.
- Cattivo: chi assegnava in blocco uno dei campi tolti ora viene ignorato invece di ricevere un errore SQL.

### Confirmation

`Tenant/tests/Unit/TenantModelsTest.php`, `Tenant/tests/Unit/Traits/SushiToJsonTest.php`,
`Tenant/tests/Unit/Actions/GetTenantNameActionTest.php`.

## Esito

- Revisione indipendente: nessun problema alto o medio, sette bassi, tutti corretti (tra questi: i seeder con record finti
  non girano in produzione, e la factory dei domini crea righe che si ritrovano).
- Suite Tenant in corsia isolata (MariaDB usa e getta): da 122 rossi a **0**, 297 passati, 1 saltato.
- PHPStan `max` sui file toccati: 0 errori. Pint: a posto.
- La sincronizzazione dei moduli puo' togliere di nuovo il collegamento al `TestCase`: vedi
  [#1311](https://github.com/quaeris-tv/base_quaeris_fila5/issues/1311).
