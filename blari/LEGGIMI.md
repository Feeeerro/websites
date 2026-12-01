# Sito Blari: come è fatto e cosa manca

## Pagine
| File | Pagina |
|---|---|
| `index.html` | Home |
| `chi-siamo.html` | Chi siamo |
| `collezione.html` | Collezione (con filtri) |
| `zaino-trasferta.html` | Scheda prodotto + anteprima personalizzazione (modello per i prossimi prodotti) |
| `contatti.html` | Contatti + domande frequenti |

Il sito è in HTML, CSS e JavaScript semplici, senza programmi da installare: si carica così com'è su Hostinger (cartella `public_html`).

## Da compilare prima della pubblicazione
1. **`assets/js/config.js`**: numero WhatsApp, email, indirizzo per i moduli (es. Formspree, gratuito fino a 50 invii al mese).
   - Senza indirizzo dei moduli: pre-ordini e contatti aprono WhatsApp con il messaggio pronto; **la newsletter non salva gli indirizzi**.
2. **Link social**: Instagram e TikTok ora puntano a `#` (header, footer, contatti).
3. **Testi tra parentesi quadre** (evidenziati in giallo): cognome, categoria e anni del founder, nome del socio.
4. **Scheda tecnica** (badge giallo "da inserire / da verificare"): dimensioni, peso, materiali, paese di produzione.
   Come dice il documento di posizionamento: scrivere "idrorepellente" e "ventilato" solo dopo aver visto le schede tecniche.
5. **Privacy, cookie e termini**: le pagine non esistono ancora (link a `#`). Servono prima di raccogliere dati con i moduli.
6. **Foto**: quelle in `assets/img/stock/` sono foto stock di Unsplash (licenza gratuita, anche per uso commerciale) da sostituire con le vostre.
   Pochette, borsone e kit hanno un disegno al posto della foto.

## Immagini del prodotto
- `zaino-verde.png`, `zaino-nero.png`: zaino scontornato dalla foto originale.
- `zaino-*-blank.png`: stesso zaino senza la scritta "FILIPPO D.", usato per l'anteprima della personalizzazione.
- `logo-verde.png`, `logo-bianco.png`, `logo-nero.png`: logo su sfondo trasparente, ricavato dal JPEG.
  Quando avrete il logo vettoriale (SVG) basta sostituire questi file.

## Shopify
Il sito non va buttato quando passerete alla vendita online. Le strade sono due:
- **Shopify Starter + Buy Button**: il sito resta questo, su Hostinger; si incollano i pulsanti "Acquista" di Shopify al posto di "Prenota". È l'opzione più economica.
- **Tema Shopify**: si converte questo design in un tema Shopify e si lascia Hostinger. È più lavoro, ma carrello, pagamenti e newsletter li gestisce tutti Shopify.
