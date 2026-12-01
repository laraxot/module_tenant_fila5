---
title: "File parcheggiati — Tenant"
document_type: index
category: documentation
module: Tenant
status: active
updated_at: '2026-12-01'
---

# File parcheggiati

File con estensione finta (`.up`, `.test`) spostati qui da `app/` il 2026-12-01
([base_quaeris_fila5#286](https://github.com/laraxot/base_quaeris_fila5/issues/286)),
conservando il percorso d'origine sotto `app/`.

## Perche' non stavano in `app/`

In `app/` sta solo codice che gira. Un file con estensione finta accanto a quello vivo e'
ambiguo per chi legge: due versioni affiancate, e non c'e' modo di sapere quale sia la
nuova. Il guard lo rifiuta
(`.github/workflows/guard.yml`, passo «Nessun file di backup sotto Modules/*/app»).

## Perche' non sono stati cancellati

Perche' nessuno sa piu' a cosa servissero, e cancellarli renderebbe la domanda
irrecuperabile. Chi riconosce un file qui dentro faccia una delle due cose: lo riporta in
`app/` come codice vero, oppure lo cancella scrivendo in questo README che l'ha fatto.

## Avvertenza: alcuni sono corrotti

Molti erano **coppie che differivano solo per maiuscole** — il segno di un sync fatto su un
filesystem insensibile al caso. Dove i due gemelli erano identici ne e' rimasto uno solo.
Dove divergevano, il gemello minuscolo e' rimasto col suffisso `.variante-minuscola`, e
**va letto sapendo che e' mutilato**: misurato il 2026-12-01,
`versionsrelationmanager.php.up` ha la stessa firma di metodo ripetuta cinque volte, e
`notificationlogresource.test` ha 51 righe in meno del gemello.

Quindi: nessuno di questi file va riportato in `app/` senza averlo letto per intero.
