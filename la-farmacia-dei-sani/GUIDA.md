# Farmacia dei Sani — Guida al sito

Sito del pub. Contiene:

- un **sito pubblico** di 11 pagine: Home, Menù, Prenota, Chi siamo, Galleria, Eventi, Contatti, FAQ, Lavora con noi, Privacy, Cookie;
- un sistema di **prenotazione** via email o WhatsApp;
- l'**ordinazione dal tavolo** con QR code;
- un'**area riservata** per lo staff.

È tutto pronto all'uso. Si carica su Hostinger e si installa in pochi minuti, senza programmare nulla.

---

## 1. Hostinger va bene?

Sì. Il sito è in **PHP 8 + database**, la tecnologia che Hostinger supporta su tutti i piani di web hosting (Single, Premium, Business). Non servono VPS né servizi esterni a pagamento.

| Cosa serve | Dove si trova su Hostinger |
|---|---|
| PHP 8.1 o superiore | hPanel → Avanzate → Configurazione PHP |
| Database | **SQLite**: un semplice file, già pronto e senza configurazione. In alternativa **MySQL**: hPanel → Database |
| Certificato SSL (https) | gratuito, si attiva da hPanel → Sicurezza → SSL |
| Casella email per inviare le conferme | hPanel → Email (inclusa nei piani Premium/Business) |

Il piano consigliato è **Premium** o **Business**: includono dominio gratuito il primo anno, caselle email e backup.

---

## 2. Struttura delle cartelle

```
site/                    ← tutto il contenuto va dentro "public_html" su Hostinger
├── app/                 ← configurazione e logica (NON accessibile dal web)
│   ├── config.php       ← ★ contatti, orari, email, dati legali, database
│   ├── menu.php         ← ★ il menù: piatti, prezzi, ingredienti, allergeni
│   └── content.php      ← ★ eventi, recensioni, galleria, FAQ, posizioni aperte
├── data/                ← database e log (NON accessibile dal web)
├── assets/              ← stile, script, font e immagini
├── api/                 ← invio prenotazioni, ordini, candidature
├── staff/               ← area riservata
├── ordina.php           ← pagina che si apre scansionando il QR del tavolo
├── install.php          ← installazione guidata (da usare una volta)
└── *.php                ← le pagine del sito
```

I file segnati con ★ sono quelli che modificherai più spesso.

---

## 3. Provare il sito sul tuo PC

1. Installa PHP 8.x: per esempio [XAMPP](https://www.apachefriends.org/it/) oppure lo zip ufficiale da windows.php.net.
2. Apri un terminale nella cartella `site` e avvia il server:

   ```bash
   php -S localhost:8000 router.php
   ```

3. Apri `http://localhost:8000`.

La demo che ti consegno è **già installata**: ci sono già i tavoli, un ordine e una prenotazione di prova. Le credenziali di prova sono in `docs/credenziali-demo.txt`.

In modalità demo (`'demo' => true` in `config.php`) **le email non partono davvero**: finiscono nel file `site/data/mail.log`, dove puoi leggerle.

---

## 4. Pubblicare su Hostinger, passo per passo

1. **Dominio e SSL.** Collega il dominio al piano di hosting e attiva l'SSL gratuito.

2. **Versione PHP.** Da hPanel → Configurazione PHP scegli **PHP 8.2 o 8.3**. Nella scheda "Estensioni PHP" verifica che siano attive `pdo_sqlite` (o `pdo_mysql`) e `mbstring`.

3. **Database pulito.** Prima di caricare, cancella il database della demo. Elimina dal tuo PC questi file in `site/data/` (sono solo dati di prova):
   - `database.sqlite`, `database.sqlite-wal`, `database.sqlite-shm`
   - `mail.log`

   Non toccare il file `.htaccess`.

4. **Caricamento.** Con il File Manager di hPanel (o FileZilla) carica **il contenuto** della cartella `site/` dentro `public_html/`. Carica anche i file nascosti `.htaccess`.

5. **Configurazione.** Modifica `public_html/app/config.php`:
   - `'demo' => false`
   - `'base_url' => 'https://www.iltuodominio.it'`
   - nella sezione `site`: l'email pubblica del locale;
   - nella sezione `legal`: ragione sociale, P.IVA, sede legale, PEC;
   - **email** (vedi sotto).

6. **Email (consigliato SMTP).**
   1. In hPanel → Email crea la casella, per esempio `prenotazioni@iltuodominio.it`.
   2. In `config.php` imposta:

      ```php
      'transport' => 'smtp',
      'from' => 'prenotazioni@iltuodominio.it',
      'restaurant_to' => 'email-del-ristorante@...',   // dove arrivano le prenotazioni
      'smtp' => ['host' => 'smtp.hostinger.com', 'port' => 465,
                 'user' => 'prenotazioni@iltuodominio.it', 'pass' => 'PASSWORD-CASELLA'],
      ```

   3. Per non finire nello spam: in hPanel → Email → "Autenticazione" verifica che **SPF, DKIM e DMARC** siano attivi.

7. **Database MySQL (facoltativo).** SQLite va benissimo per un locale. Se preferisci MySQL:
   1. Crea il database in hPanel → Database MySQL.
   2. In `config.php` imposta `'driver' => 'mysql'` e compila `host`, `name`, `user`, `pass`.

8. **Installazione.** Apri `https://www.iltuodominio.it/install.php`:
   - crea il **tuo account amministratore** con una password nuova;
   - scegli quanti tavoli interni ed esterni creare.

   Poi **elimina `install.php`** dal server: dopo il primo utilizzo si blocca da solo, ma è meglio toglierlo.

9. **Account dello staff.** Entra in `/staff/` → scheda **Staff** e crea un account per ogni addetto. Il ruolo "Staff" può gestire ordini, prenotazioni e tavoli. Il ruolo "Amministratore" può anche gestire gli account e cancellare i tavoli.

10. **Prova finale.** Fai una prenotazione di prova e controlla che le email arrivino. Poi apri il link di un tavolo dal telefono e fai un ordine.

---

## 5. QR code dei tavoli

1. Entra nell'area staff → scheda **Tavoli**. Ogni tavolo ha il suo link, per esempio `https://www.iltuodominio.it/ordina?t=399j7txd`.
2. Copialo con il pulsante "copia".
3. Genera il QR con un generatore gratuito: Canva (app "QR code"), QR Code Monkey, oppure il generatore di Google Chrome (tasto destro sulla pagina → "Crea codice QR").
4. Stampa e metti sul tavolo **il QR insieme al nome del tavolo** (per esempio "Tavolo 7").

Cose utili da sapere:

- Puoi **rinominare** i tavoli (per esempio "Esterno 3") senza cambiare il QR.
- **"Nuovo link"** invalida il vecchio QR. Serve se un QR viene fotografato e usato da fuori: dopo dovrai ristampare quel QR.
- **"Disattiva"** blocca temporaneamente gli ordini da quel tavolo.

## 6. Come funziona l'area staff

- **Ordini.** Le colonne sono: *Da confermare → In preparazione → Serviti → Chiusi oggi*.
  - L'elenco si aggiorna da solo ogni 4 secondi.
  - Con l'icona dell'altoparlante attivi l'**avviso sonoro** per i nuovi ordini. Va attivato ogni volta che apri il pannello: è una regola dei browser.
  - Il cliente vede lo stato del suo ordine in tempo reale sul telefono.
- **Chiudi conto e libera.** Nella scheda Tavoli, dopo il pagamento in cassa, chiude in un colpo tutti gli ordini serviti di quel tavolo. Il tavolo passa alla **comitiva successiva**: chi si siede dopo non vede gli ordini del gruppo precedente. La scheda mostra anche il conto della comitiva attuale.
- **Comitive automatiche.** Il tavolo passa da solo alla comitiva successiva anche quando lo staff chiude l'ultimo ordine ancora aperto. Lo stesso succede se il tavolo resta senza ordini per più di 3 ore (valore modificabile in `config.php` → `ordering.session_timeout_hours`).
- **Prenotazioni.** "Conferma" o "Rifiuta" inviano in automatico un'email al cliente. Puoi aggiungere un messaggio personale. Da ogni prenotazione puoi anche chiamare il cliente o scrivergli su WhatsApp con un tocco.
- **Dispositivi.** Funziona su tablet, telefono e PC. Più addetti possono stare collegati contemporaneamente.

## 7. Modificare i contenuti

- **Menù** → `app/menu.php`. I prezzi sono in centesimi: `1050` = 10,50 €.
  - Per segnare un piatto come **esaurito** aggiungi `'disponibile' => false`: sparisce dagli ordini al tavolo.
  - La pagina /menu, gli ordini e i dati per Google si aggiornano da soli.
- **Orari** → `app/config.php`, sezione `hours`. Gli orari prenotabili si calcolano da qui.
- **Eventi, recensioni, galleria, FAQ, posizioni aperte** → `app/content.php`.
- **Foto** → mettile in `assets/img/` in formato `.webp` (puoi convertirle gratis con squoosh.app). Poi usa il nome del file senza estensione, per esempio `'img' => 'mio-burger'`.

---

## 8. SEO: cosa è già pronto e cosa fare dopo

Già incluso:

- titolo, descrizione e URL canonico su ogni pagina;
- anteprima per i social (Open Graph);
- dati strutturati Google per **ristorante/pub** (indirizzo, orari, telefono, prezzi);
- dati strutturati per **menù**, **FAQ** e briciole di pane;
- `sitemap.xml` e `robots.txt` automatici;
- URL puliti (`/menu`, `/prenota`…);
- immagini leggere (WebP) e font caricati dal tuo server, senza richieste a Google.

Da fare dopo la pubblicazione:

1. **Google Search Console.** Aggiungi il dominio e invia `https://www.iltuodominio.it/sitemap.xml`.
2. **Google Business Profile.**
   - Metti il link al sito e alla pagina `/prenota` come "link per prenotazioni".
   - Copia il link "Chiedi recensioni" in `config.php` (`google_review_url`).
   - Aggiorna voto e numero di recensioni (`google_rating`, `google_reviews`).
3. **Recensioni.** Sostituisci quelle di esempio in `content.php` con recensioni vere copiate da Google.
4. **Google Analytics.** Crea una proprietà GA4 e incolla l'ID (`G-XXXXXXX`) in `config.php` → `analytics.ga_id`. Si attiva solo per chi accetta i cookie statistici.
5. **Eventi.** Pubblica regolarmente in `/eventi`: contenuti nuovi aiutano il posizionamento locale.

## 9. Prima di andare online (checklist)

- [ ] `demo => false` e `base_url` con il dominio vero
- [ ] Email del ristorante in `site.email` e `mail.restaurant_to`
- [ ] SMTP configurato e prova di invio riuscita
- [ ] Ragione sociale, P.IVA, sede e PEC in `legal`
- [ ] Testo della privacy policy verificato (è un modello generico)
- [ ] Orari reali in `hours`
- [ ] Menù e prezzi reali in `menu.php`
- [ ] Foto vere del locale e dei piatti (quelle attuali sono gratuite da Unsplash)
- [ ] Recensioni vere al posto di quelle di esempio
- [ ] `install.php` eliminato dopo l'installazione
- [ ] QR code stampati e testati su ogni tavolo

## 10. Crediti immagini

Le foto attuali vengono da [Unsplash](https://unsplash.com/license) e sono gratuite anche per uso commerciale, senza obbligo di citazione. Il logo è quello fornito dal locale.
