# Manuale guest — Tenant

## Chi sei come guest
Sei un visitatore non autenticato che arriva su un dominio servito
da una base Laraxot con Tenant montato. Tenant risolve *per quale
organizzazione* si lavora (dominio → tenant, impostazioni,
sottoscrizione); non gestisce login, ruoli o permessi: quelli sono
del modulo User e della base ospite.

## Cosa puoi fare davvero
- Aprire l'indirizzo pubblico dell'organizzazione: il tenant viene
  risolto dal dominio, senza che tu scelga nulla.
- Vedere le pagine pubbliche che la base ospite espone per quel
  tenant (contenuti e branding dipendono dalla base, non da Tenant).
- Arrivare alla pagina di accesso della base/User per autenticarti.

## Cosa NON puoi fare
- Nessuna schermata Tenant per guest: anagrafica tenant, domini,
  impostazioni e sottoscrizioni sono solo nel pannello admin
  (`AdminPanelProvider`, vedi [admin.md](admin.md)).
- Nessuna policy dedicata nel modulo (`app/Policies` assente,
  verificato 26 dicembre 2026): i permessi vengono da User/base.
- Se il dominio non corrisponde a nessun tenant, il comportamento
  esatto (errore, redirect, pagina di cortesia) dipende dalla base
  ospite: **da verificare a app accesa**, non promesso qui.

## Screenshot da catturare
1. Home pubblica su dominio tenant valido — guest, dati demo.
2. Pagina di accesso raggiunta dal dominio tenant — guest.
3. Dominio non riconosciuto — guest (comportamento reale della base).
Nessuno screenshot guest referenziato: in `docs/manuals/assets/`
esistono asset e `screenshots.json` (verificato 26/12), ma nessun
asset guest è stato verificato in questo passaggio.

## Manuali collegati
- [Indice](README.md) · [Utente](user.md) · [Admin](admin.md) · [Superadmin](superadmin.md)
