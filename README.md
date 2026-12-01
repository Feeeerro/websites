# websites

I siti web che ho progettato e sviluppato: lavori per clienti, proposte per attività con cui vorrei collaborare e il mio portfolio. Ogni sito ha la sua cartella ed è pubblicato con GitHub Pages.

## Siti

| Sito                                    | Anno | Tecnologie                         | Demo                                                           |
| --------------------------------------- | ---- | ---------------------------------- | -------------------------------------------------------------- |
| Blari                                   | 2026 | HTML, CSS, JavaScript              | [Apri](https://feeeerro.github.io/websites/blari/)             |
| Thetis Rehab                            | 2026 | HTML, CSS, JavaScript, PHP         | [Apri](https://feeeerro.github.io/websites/thetis-rehab/sito/) |
| Ivana Parrucchieri & Boutique (concept) | 2026 | HTML, CSS, JavaScript              | [Apri](https://feeeerro.github.io/websites/ivana-hair-saloon/) |
| La Farmacia dei Sani (concept)          | 2026 | PHP, SQLite, JavaScript            | Richiede PHP, vedi sotto                                       |
| Portfolio                               | 2026 | HTML, CSS, JavaScript, GSAP, Lenis | [Apri](https://feeeerro.github.io/websites/portfolio/)         |

### Blari

Sito vetrina per un brand di zaini e borse con vano scarpe separato. Ha una collezione con filtri, una scheda prodotto con l'anteprima della personalizzazione e i pre-ordini via WhatsApp.

### Thetis Rehab

Sito per uno studio di fisioterapia a Chieti, con una pagina per ogni trattamento e per ogni operatore, un blog e un modulo di prenotazione.

### Ivana Parrucchieri & Boutique (concept)

Proposta di sito per un salone di parrucchieri che ha anche una boutique di abbigliamento: prenotazione online degli appuntamenti, negozio con carrello e gift card.

### La Farmacia dei Sani (concept)

Proposta di sito per un pub di Chieti, con menù e allergeni, prenotazioni via email e WhatsApp, ordinazioni dal tavolo con QR code e un'area riservata allo staff.

### Portfolio

Il mio sito da web developer freelance, in italiano e inglese, con animazioni allo scroll e modulo di contatto.

## Struttura

```
websites/
├── blari/
├── ivana-hair-saloon/
├── la-farmacia-dei-sani/
│   └── site/          ← sito PHP
├── thetis-rehab/
└── portfolio/
```

## Vedere i siti in locale

Per Blari, Ivana, Thetis Rehab e il portfolio basta un server locale avviato dalla cartella principale della repository:

```bash
python -m http.server 8000
```

Poi si apre il sito nel browser, per esempio `http://localhost:8000/blari/`.

La Farmacia dei Sani usa PHP e un database SQLite, che GitHub Pages non supporta, quindi per provarla serve PHP sul computer. Le istruzioni sono in [`la-farmacia-dei-sani/GUIDA.md`](la-farmacia-dei-sani/GUIDA.md).

## Note sui concept

Ivana Parrucchieri & Boutique e La Farmacia dei Sani sono proposte che ho realizzato di mia iniziativa: nessuna delle due attività le ha commissionate e non sono i loro siti ufficiali. Nomi e marchi appartengono ai rispettivi proprietari.

## Autore

Roberto Ferrari, web developer freelance a Chieti.

- Portfolio: https://feeeerro.github.io/websites/portfolio/
- LinkedIn: https://www.linkedin.com/in/roberto-ferrari44
- GitHub: https://github.com/Feeeerro
