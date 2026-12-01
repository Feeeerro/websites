# Sito Thetis Rehab — Guida rapida

Il sito è nella cartella **`sito/`**. È fatto solo di HTML, CSS e JavaScript, più un file PHP per il modulo contatti. Su Hostinger va caricato **il contenuto** di `sito/` dentro `public_html`.

## Struttura

```
sito/
├── index.html                 Home
├── chi-siamo.html             Chi siamo (team, studio, metodo, galleria)
├── servizi.html               Elenco di tutti i servizi
├── servizi/*.html             6 pagine trattamento
├── team/*.html                2 pagine operatore
├── blog.html, blog/*.html     Blog + 2 articoli di esempio
├── contatti.html              Contatti, modulo di prenotazione e mappa
├── privacy-policy.html        Bozza informativa privacy
├── cookie-policy.html         Bozza cookie policy
├── 404.html                   Pagina di errore
├── invia-richiesta.php        Invio email del modulo contatti
├── .htaccess, robots.txt, sitemap.xml
└── assets/ (css, js, img)
```

## Da sostituire prima della pubblicazione

Tutti i dati qui sotto sono **segnaposto**. Per trovarli in tutte le pagine usa "Cerca e sostituisci nei file" del tuo editor (in VS Code: Ctrl+Shift+H).

| Dato | Valore segnaposto | Dove compare |
|---|---|---|
| WhatsApp studio | `+39 333 000 0000` / `393330000000` | tutte le pagine |
| Telefono Giorgia | `+39 333 000 0001` / `393330000001` | tutte le pagine (barra contatti, footer), contatti, team |
| Telefono Lorenzo | `+39 333 000 0002` / `393330000002` | tutte le pagine (barra contatti, footer), contatti, team |
| Email | `info@`, `giorgia.deluca@`, `lorenzo.ricucci@thetisrehab.it` | tutte le pagine + `invia-richiesta.php` |
| Indirizzo | `Via Esempio 1`, `66100 Chieti (CH)` | tutte le pagine |
| Mappa | `q=Chieti%2C%20CH` / `query=Chieti%2C+CH` | tutte le pagine (link) + contatti.html (mappa) |
| Ragione sociale e P.IVA | `Thetis Rehab S.r.l.s.` · `00000000000` | footer, privacy |
| Orari | Lun–Ven 08:30–20:00, Sab 09:00–13:00 | footer, contatti, dati strutturati della home |
| Social | `instagram.com/thetisrehab`, `facebook.com/thetisrehab` | footer |
| Dominio | `https://www.thetisrehab.it` | `<head>` di ogni pagina, sitemap.xml, robots.txt |
| Biografie, titoli, corsi ed esperienze degli operatori | inventati | team/*.html, chi-siamo.html |
| Testi dei trattamenti | bozze da far rivedere | servizi/*.html |
| Logo | logo provvisorio (onda + T) | header, footer, `assets/img/favicon.svg` |

## Immagini da sostituire

Le foto attuali sono segnaposto: alcune vengono dalla cartella `media/`, altre da **Unsplash** (licenza gratuita) e sono caricate direttamente dai server di Unsplash. Dopo il servizio fotografico:

1. salva le foto in `sito/assets/img/` (formato `.jpg` o `.webp`, larghezza massima circa 1600px, peso sotto i 300 KB);
2. nelle pagine sostituisci gli indirizzi `https://images.unsplash.com/...` (e il relativo `srcset`) con `assets/img/nome-foto.jpg`. Nelle pagine dentro `servizi/`, `team/` e `blog/` il percorso diventa `../assets/img/nome-foto.jpg`.

Foto più importanti: la coppia di operatori (Chi siamo), il ritratto di ciascun operatore, le 6 immagini dei trattamenti, la galleria dello studio.

## Modulo contatti (Hostinger)

1. Su Hostinger crea le caselle email: `giorgia.deluca@`, `lorenzo.ricucci@` e una casella mittente, per esempio `noreply@` (oppure usa quelle reali).
2. Apri `sito/invia-richiesta.php` e controlla la sezione **CONFIGURAZIONE** in alto.
3. Il messaggio arriva al fisioterapista scelto nel modulo; con "Nessuna preferenza" arriva a entrambi. "Rispondi" scrive direttamente al paziente.

> In anteprima locale il modulo mostra un messaggio di errore: è normale, il PHP funziona solo sul server.

## Privacy e cookie

- Il banner cookie è già attivo. La mappa di Google si carica solo dopo il consenso.
- `privacy-policy.html` e `cookie-policy.html` sono **bozze**: falle verificare a un consulente privacy oppure generale con un servizio come iubenda.
- Consiglio: prima di pubblicare, ospita i font Figtree e Noto Sans direttamente sul server (per esempio con google-webfonts-helper), così non si collegano a Google.
- Se aggiungerai Google Analytics, va inserito nel banner come categoria "statistiche" e dichiarato nella cookie policy.

## Dopo la pubblicazione

- Attiva l'SSL su Hostinger e togli il commento dalle righe HTTPS in `.htaccess`.
- Invia `sitemap.xml` a Google Search Console.
- Crea la scheda Google Business Profile con lo stesso indirizzo, telefono e orari del sito.

## Aggiungere un nuovo articolo al blog

1. Duplica `sito/blog/ernia-discale-e-grave.html` e rinominalo, per esempio `blog/nuovo-articolo.html`.
2. Modifica titolo, `<meta name="description">`, categoria, autore, data, immagine, indice e testo.
3. In `sito/blog.html` copia un blocco `<li data-cat="...">` della griglia e aggiorna link, titolo e anteprima.
4. Aggiungi il nuovo indirizzo a `sitemap.xml`.
