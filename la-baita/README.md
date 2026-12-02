# La Baita – sito web

Sito statico (HTML, CSS e JavaScript puri, nessuna dipendenza) per La Baita, birreria, pizzeria e braceria a Chieti Scalo.

## Pagine

| File | Contenuto |
|---|---|
| `index.html` | Home: hero, storia, galleria, piatti in evidenza, esperienza, eventi, recensioni, prenotazione, orari e mappa |
| `chi-siamo.html` | Storia del locale, punti di forza, spazi, feste ed eventi |
| `menu.html` | Menu completo con prezzi e barra delle categorie |
| `contatti.html` | Contatti, prenotazione, orari e mappa, modulo eventi, domande frequenti |

## Struttura

```
assets/css/style.css      stili (variabili colore e tipografia in cima al file)
assets/js/main.js         menu mobile, galleria, prenotazione, orari, mappa
assets/img/photos/        foto del locale (da Instagram e Facebook, in .webp)
assets/img/wood/          texture del legno ritagliate da media/wood*.png
assets/img/logo-baita.png logo originale con sfondo trasparente (200 px)
media/, docs/             materiali di partenza, non servono online
```

## Provarlo in locale

Apri `index.html` nel browser, oppure avvia un server:

```
python -m http.server 5520
```

e vai su http://localhost:5520.

## Pubblicazione

- **GitHub Pages**: carica il contenuto della cartella in un repository e attiva Pages sul branch principale (cartella root).
- **Hostinger**: carica tutto in `public_html` tramite File Manager o FTP.

Le cartelle `media/` e `docs/` si possono escludere.

## Da completare prima della messa online

- **Prenotazioni e modulo eventi**: per ora sono solo interfaccia e non inviano nulla. Si possono collegare a un servizio email (Formspree, Netlify Forms, PHP su Hostinger) o al modulo Pienissimo che il locale già usa su Instagram.
- **Dati da verificare con il locale**: orari (martedì incluso), prezzi del menu (presi dal menu del proprietario su Restaurant Guru), ingredienti della "Pinsa Baita".
- **Foto**: quelle attuali arrivano dai social e hanno una risoluzione bassa (360–640 px). Con foto originali in alta qualità hero e galleria migliorano molto.
- **SEO**: quando c'è il dominio, aggiungere `canonical`, URL assoluti in `og:image` e nei dati strutturati, `sitemap.xml` e `robots.txt`.
- **Privacy**: aggiungere una pagina privacy e cookie se si attivano moduli reali o strumenti di analisi.
