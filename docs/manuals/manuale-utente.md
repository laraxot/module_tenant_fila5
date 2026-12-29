---
title: "Manuale utente — Pannello Tenant"
document_type: guide
status: active
module: Tenant
updated: 2026-12-28
qmd: "manuale utente tenant pannello admin domini impostazioni sito"
---

# Manuale utente — Pannello Tenant

Questo manuale descrive il pannello del modulo **Tenant**, su `/tenant/admin`. Ogni schermata è una cattura reale,
con data e rotta nella didascalia e la sua impronta in `screenshots.json`. I dati nelle immagini sono inventati.
Quando un passo è ricavato dal codice e non è stato provato, è scritto.

## Scopo

Il pannello mostra quali domini l'installazione riconosce e permette di cambiare il nome del sito e l'altezza del logo.
Il tenant su cui lavori è quello del dominio da cui sei entrato. Utenti e ruoli si gestiscono nel modulo User.

## Accesso

Pagina di accesso: `/tenant/admin/login`. Serve un ruolo pannello `tenant::admin`, `tenant::operator`, `tenant::supervisor` o `tenant::reader`, oppure `super-admin`; l'elenco domini segue la policy `domain.*` (`tenant::admin` e `super-admin` la superano).

![Pagina di accesso al pannello Tenant con email e password](assets/login.webp)

*Figura: pagina di accesso — schermata reale del 28 dicembre 2026 (`/tenant/admin/login`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

1. Scrivi **Email** e **Password**. **Mostra password** fa vedere quello che stai scrivendo.
2. Spunta **Ricordami** solo su un dispositivo tuo.
3. Premi **Accedi**.

Se hai dimenticato la password usa **Hai smarrito la password?**. Se entri ma non vedi una voce di menu, il tuo account
non ha il permesso per quella sezione: chiedilo a chi gestisce i ruoli.

## Dashboard

Rotta: `/tenant/admin`.

![Dashboard del pannello Tenant con i collegamenti a Domini e Impostazioni](assets/dashboard.webp)

*Figura: dashboard — schermata reale del 28 dicembre 2026 (`/tenant/admin`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

La **Panoramica pannello** porta alle sezioni che puoi aprire. Il numero accanto a **Domini** dice quanti sono.

## Domini

Rotta: `/tenant/admin/domains`.

![Elenco dei domini filtrato con la ricerca localhost](assets/domini.webp)

*Figura: elenco dei domini, filtrato con la ricerca «localhost» — schermata reale del 28 dicembre 2026 (`/tenant/admin/domains`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

L'immagine è filtrata apposta: l'elenco completo contiene i nomi configurati sull'installazione, da non pubblicare.

Per trovare un dominio scrivi parte del nome in **Cerca**. Un dominio non è un record salvato: è una cartella di
configurazione sul server. Per questo non c'è un pulsante per crearlo e nella modifica il campo **Dominio** è bloccato.
Per aggiungerne uno serve chi gestisce il server ([manuale amministratore](admin.md)).

Le icone vedi, modifica ed elimina sulle righe si vedono nella schermata ma non sono state provate (la risorsa registra solo la pagina elenco): non usarle su un dominio vero.

## Impostazioni

Rotta: `/tenant/admin/setting`. La voce compare solo ai super-admin.

![Impostazioni con nome del sito e altezza del logo](assets/impostazioni.webp)

*Figura: impostazioni del sito — schermata reale del 28 dicembre 2026 (`/tenant/admin/setting`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

1. Scrivi il **Nome del sito** (al massimo 120 caratteri): compare nei pannelli e nel sito pubblico.
2. Scrivi l'**Altezza del logo** con l'unità di misura, per esempio `2em` o `32px`.
3. Premi **Salva**.

Senza unità di misura il valore non viene accettato. La modifica vale solo per il tenant del dominio da cui sei entrato:
controlla l'indirizzo prima di salvare. Il salvataggio non è stato provato per questo manuale.

## Domande frequenti

**Un dominio non compare.** Manca la sua cartella di configurazione, o non contiene file `.php`.

**Ho salvato e non è cambiato niente.** Probabilmente sei entrato da un altro dominio.

**Vedo i dati di un'altra organizzazione.** Fermati e segnalalo. Controlla l'indirizzo: è il dominio a decidere su quale
tenant lavori. Non correggere i dati a mano.

## Tastiera, zoom e telefono

Il pannello deve potersi usare anche solo con **Tab** e **Invio** e con lo zoom del browser (Ctrl e +). Se un
pulsante non si raggiunge o non si legge, segnala pagina e passo: è un difetto da correggere, non un tuo errore.

## Fonti

- `laravel/Modules/Tenant/app/Providers/Filament/AdminPanelProvider.php`
- `laravel/Modules/Tenant/app/Filament/Pages/Dashboard.php`, `SettingPage.php`
- `laravel/Modules/Tenant/app/Filament/Resources/DomainResource.php` e relativi `Schemas/`, `Tables/`, `Pages/`
- `laravel/Modules/Tenant/app/Models/Domain.php`, `app/Actions/Domains/GetDomainsArrayAction.php`
- `laravel/Modules/Tenant/app/Datas/TenantConfigData.php`
- `laravel/Modules/Tenant/lang/it/` (`domain.php`, `domain_form.php`, `setting.php`, `tenant.php`)
- `route:list --path=tenant/admin` (9 route)

## Riferimenti semantici per gli agenti AI (@see)

@see laravel/Modules/Tenant/app/Providers/Filament/AdminPanelProvider.php
@see laravel/Modules/Tenant/app/Filament/Pages/Dashboard.php
@see laravel/Modules/Tenant/app/Filament/Pages/SettingPage.php
@see laravel/Modules/Tenant/app/Filament/Resources/DomainResource.php
@see laravel/Modules/Tenant/app/Models/Domain.php
@see laravel/Modules/Tenant/app/Actions/Domains/GetDomainsArrayAction.php
@see laravel/Modules/Tenant/app/Datas/TenantConfigData.php
@see laravel/Modules/Tenant/lang/it/domain.php
@see laravel/Modules/Tenant/lang/it/domain_form.php
@see laravel/Modules/Tenant/lang/it/setting.php
@see laravel/Modules/Tenant/docs/manuals/screenshots.json
