# Manuali — Tenant (multi-tenancy Laraxot)

Indice dei manuali d'uso del modulo `laraxot/module_tenant_fila5`
(montato nelle basi Laraxot come `laravel/Modules/Tenant`, branch `dev`).

## A cosa serve il modulo

Una sola installazione serve più organizzazioni — ditte, enti,
clienti — senza mescolare dati e configurazioni. Tenant definisce
chi è il tenant corrente, da quale dominio arriva e con quali
impostazioni (`Tenant`, `TenantDomain`, `Domain`, `TenantSetting`,
`TenantSubscription`, `DatabaseConfig`); i moduli di dominio
lavorano già dentro quel perimetro.

Tenant **non** gestisce identità, login, ruoli e permessi: stanno
nel modulo User (richiesto in `module.json` insieme a Xot e UI).
Tenant dice *per quale organizzazione* si lavora, User dice *chi*
sta lavorando.

## Chi interagisce davvero — e perché

| Tipo di utente | Interagisce? | Perché | Manuale |
|---|---|---|---|
| Utente normale (operatore dell'organizzazione) | **No, non direttamente** | Non esiste un pannello o una schermata Tenant per lui: lavora nei moduli di dominio, dentro il tenant già risolto dal dominio. Nessuna policy dedicata nel modulo (`app/Policies` assente in repo). | [user.md](user.md) |
| Admin (amministratore di piattaforma / base) | **Sì** | `module.json` dichiara il provider Filament `Modules\Tenant\Providers\Filament\AdminPanelProvider`; in `app/Filament` esistono `Forms`, `Pages`, `Resources`: è lui che gestisce anagrafica tenant, domini, impostazioni e sottoscrizioni. | [admin.md](admin.md) |
| Superadmin | **Non distinto nel codice verificato** | Nessuna evidenza di un ruolo/pannello superadmin separato in questo modulo: ruoli e permessi sono del modulo User. Se la base ospite definisce un superadmin, per Tenant coincide con l'admin di piattaforma. | [superadmin.md](superadmin.md) |

## Stato di verifica di questi manuali

Verificato nel codice reale (23 dicembre 2026) prima di un rate
limit GitHub (HTTP 429) che ha interrotto la lettura: `module.json`,
`composer.json`, struttura `app/Filament` (`Forms`, `Pages`,
`Resources`), assenza di `app/Policies`, e il README preparato del
modulo come punto di partenza verificato.

**Non ancora verificati** per il rate limit: nomi esatti delle
singole Resource/Page/Widget in `app/Filament`, etichette in
`lang/it`, rotte in `routes`, contenuti di `config/`, docs
esistenti e presenza di screenshot in repo. Per questo le
operazioni sono descritte con i nomi reali dei modelli e le
etichette di schermata sono marcate «da confermare in app»:
nessuna funzione è inventata.

## Screenshot

Nessuno screenshot è referenziato: non è stato possibile verificare
se ne esistano già in repo. Ogni manuale contiene la sezione
«Screenshot da catturare» con l'elenco esatto delle schermate,
del ruolo e dei dati da usare quando l'app gira.
