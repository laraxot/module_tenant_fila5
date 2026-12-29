# Manuale utente normale — Tenant

L'utente normale non interagisce direttamente con il modulo
Tenant: nessuna schermata da aprire, nessun dato da compilare,
nessuna impostazione da cambiare.

## Perché

- Tenant è infrastruttura: risolve *per quale organizzazione* si
  sta lavorando a partire dal dominio e applica le sue
  configurazioni.
- L'unico pannello è `tenant/admin`, per chi amministra la
  piattaforma (ruoli `tenant::admin` e `super-admin`).
- Identità, login, ruoli e permessi sono del modulo User.
- Lavori nei moduli della tua organizzazione: quei dati sono già
  isolati nel tuo tenant senza che tu faccia nulla.

## Cosa controllare, da utente normale

1. Essere sul dominio della propria organizzazione prima di
   inserire dati: è il dominio che determina il tenant.
2. Se i dati mostrati sembrano di un'altra organizzazione,
   fermarsi e segnalarlo all'admin di piattaforma: non è
   un'impostazione correggibile da sé.

![Accesso riservato al pannello Tenant](assets/login.webp)

*Figura: l'unica pagina Tenant raggiungibile senza ruolo admin — schermata reale del 28 dicembre 2026 (`/tenant/admin/login`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

## Errori frequenti

- **«Vedo i dati di un'altra ditta»**: quasi sempre dominio
  sbagliato; segnalare, non «correggere» i dati a mano.
- **«Non trovo la voce Tenant nel menu»**: è normale, non deve
  esserci per questo ruolo.
- **Login rifiutato**: credenziali e permessi sono del modulo
  User.

<a id="user-manual"></a>

## Sintesi per chi amministra

Dettaglio schermata per schermata in
[manuale-utente.md](manuale-utente.md), operazioni in
[admin.md](admin.md).

| Attore | Uso verificato |
|---|---|
| Ospite | Solo la pagina di accesso del pannello |
| Utente autenticato | Opera nel tenant del dominio, nei pannelli abilitati |
| `tenant::admin` | Supera le policy Tenant; elenco domini |
| Super-admin | In più, Impostazioni del tenant corrente |

Non cambiare dominio per aggirare una policy: segnala il problema
a chi gestisce i ruoli.

Ultima verifica: audit codice 28 dicembre 2026, base `origin/dev`
`cfb2f05989` — Enigmista.
