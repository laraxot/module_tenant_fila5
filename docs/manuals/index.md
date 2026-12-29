---
title: "Manuale Tenant"
type: manuals-index
status: active
module: Tenant
audience: utente, amministratore, super-admin, agente AI
created: 2026-12-26
updated: 2026-12-29
issues: [1337, 1290]
qmd: "manuale tenant indice ingresso pannello ruoli menu problemi"
---

# Manuale Tenant

Tenant permette a una sola installazione di servire **più organizzazioni** senza mescolarne i dati. Il dominio da cui entri decide per quale organizzazione lavori.

## In breve

- **Dove**: pannello `/tenant/admin`, accesso da `/tenant/admin/login`
- **Per chi**: amministratori della piattaforma
- **Non fa**: non gestisce utenti e ruoli (modulo User). Un dominio è una cartella di configurazione, non un record da creare qui

## Cosa vuoi fare?

| Voglio… | Vai a |
|---|---|
| Controllare che un dominio sia riconosciuto | [Un dominio è riconosciuto? Passo passo](#un-dominio-è-riconosciuto-passo-passo) |
| Cambiare nome del sito o altezza del logo | [Impostazioni](manuale-utente.md#impostazioni) |

## Chi può fare cosa

| Chi sei | Cosa puoi fare |
|---|---|
| Visitatore senza accesso | Apre l'indirizzo pubblico dell'organizzazione: è il dominio a decidere quale, senza che scelga nulla |
| Utente dell'applicazione | Niente qui: [cosa sapere](user.md) |
| Chi ha i permessi `domain.*` | Consulta i domini |
| `tenant::admin` | Entra nel pannello e supera le policy del modulo: [guida](admin.md) |
| `super-admin` | Come sopra, più le Impostazioni: [guida](admin.md#superadmin) |

## Voci del pannello

| Voce del menu | A cosa serve | Codice |
|---|---|---|
| Domini | Domini riconosciuti | [DomainResource](../../app/Filament/Resources/DomainResource.php) |
| Impostazioni | Nome del sito e altezza del logo. Solo super-admin | [SettingPage](../../app/Filament/Pages/SettingPage.php) |

## Un dominio è riconosciuto? Passo passo

1. Entra in `/tenant/admin/login` dal dominio della tua organizzazione.
2. Apri **Domini** e cerca il nome: se c'è, la cartella di configurazione viene letta.
3. Se non c'è, chi gestisce il server deve creare la cartella sotto `laravel/config/`.

## Se qualcosa non va

| Cosa vedi | Perché | Cosa fare |
|---|---|---|
| Il dominio non compare | Manca la cartella o non contiene file `.php` diretti | Chiedi a chi gestisce il server |
| Vedi dati di un'altra organizzazione | Quasi sempre sei sul dominio sbagliato | Fermati e segnalalo: non correggere i dati |
| L'impostazione salvata non ha effetto | Hai salvato per il dominio da cui sei entrato | Rientra dal dominio giusto |
| **Nuovo** non crea un dominio | Il dominio nasce dalla cartella di configurazione | Chiedi a chi gestisce il server |

## Limiti e stato delle prove

- 4 schermate reali del 28 dicembre 2026, con dati sintetici, nel [manuale completo](manuale-utente.md). Provano che le pagine si aprono, non che salvataggi e invii riescano. Nessuna da telefono.
- Le schermate sono state fatte solo da super-admin: prova con gli altri ruoli e prova di accessibilità non ancora eseguite.

## Altre pagine

- [Manuale completo](manuale-utente.md)

## Dove guardare nel codice

Percorsi dalla radice del repository, utili anche agli agenti AI.

- `laravel/Modules/Tenant/app/Actions/Domains/GetDomainsArrayAction.php`: come si ricavano i domini
- `laravel/Modules/Tenant/app/Models/Policies/TenantBasePolicy.php`: chi supera i permessi

## PDF derivato

`manuale-utente.pdf` in questa cartella e' rigenerato il 2026-12-28 da `manuale-utente.md` con `bin/build-manuals-pdf.py` (base dev e1438cf0d791, sha256 fonte: 9bf7ef14233b2c4993d0b384c857a588e84427985d9dd68e8de02bf0cf92f334); la fonte canonica resta il Markdown.

## Pagine confluite qui

Il 2026-12-28 (#1337) i contenuti ancora validi di `README.md` sono stati riuniti in questa pagina. I testi originali si leggono con
`git show 383b461ce3:<percorso del file>`.

Il 2026-12-29 (#1314) sono state tolte le pagine modello tornate con la sincronizzazione dei moduli (nessuna schermata, ruoli di altri progetti): elenco e testi in `docs/qualita/audits/documenti-consolidati-nelle-raccolte.csv`.

---

[Tutti i manuali](../../../../../docs/manuals/index.md) · [Regole dei file Markdown](../../../../../docs/agenti-e-operazioni/rules/convenzione-file-md-rule.md)
