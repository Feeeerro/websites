<?php
/**
 * ============================================================
 *  CONTENUTI MODIFICABILI — eventi, recensioni, galleria, FAQ, posizioni aperte
 * ============================================================
 *  Le immagini stanno in /assets/img (formato .webp consigliato).
 */

return [

    // Eventi ricorrenti (pagina /eventi e home)
    'eventi' => [
        [
            'titolo' => 'Partite in diretta',
            'quando' => 'Tutte le partite di Serie A e Champions',
            'icona'  => 'tv',
            'img'    => 'football',
            'testo'  => 'Maxischermo, birra ghiacciata e il tifo giusto. Per i big match conviene prenotare: i posti davanti allo schermo vanno via in fretta.',
        ],
        [
            'titolo' => 'Live music',
            'quando' => 'Ogni venerdì dalle 22:00',
            'icona'  => 'music',
            'img'    => 'pub-music',
            'testo'  => 'Band e cantautori del territorio, dal rock all\'acustico. Ingresso libero, consumazione al tavolo.',
        ],
        [
            'titolo' => 'Quiz Night dei Sani',
            'quando' => 'Un mercoledì al mese',
            'icona'  => 'brain',
            'img'    => 'pub-bar',
            'testo'  => 'Squadre da 2 a 6 persone, domande di ogni tipo e premi in birra per i vincitori. Iscrizione gratuita prenotando il tavolo.',
        ],
    ],

    // Recensioni mostrate in home (SOSTITUIRE con recensioni reali copiate da Google)
    'recensioni' => [
        ['nome' => 'Marco D.', 'luogo' => 'Chieti', 'voto' => 5, 'testo' => 'Il Dose Doppia è una cosa seria: carne succosa, cheddar ovunque e patatine fatte come si deve. Personale simpaticissimo, torneremo di sicuro.'],
        ['nome' => 'Giulia R.', 'luogo' => 'Pescara', 'voto' => 5, 'testo' => 'Siamo venuti per la partita e siamo rimasti fino alla chiusura. Birre sempre fresche, ordinare dal tavolo col QR è comodissimo e velocissimo.'],
        ['nome' => 'Andrea P.', 'luogo' => 'Francavilla al Mare', 'voto' => 5, 'testo' => 'Finalmente un pub con burger veg davvero buono e pane senza glutine. Gli arrosticini poi sono una chicca. Locale accogliente e prezzi onesti.'],
    ],

    // Galleria (pagina /galleria e home)
    'galleria' => [
        ['img' => 'burger-dark', 'titolo' => 'Dose Doppia', 'alt' => 'Doppio smash burger con cheddar fuso e cetriolini'],
        ['img' => 'woman-burger', 'titolo' => 'Primo morso', 'alt' => 'Ragazza che addenta un hamburger'],
        ['img' => 'beer-tap', 'titolo' => 'Alla spina', 'alt' => 'Birra bionda spillata al bancone'],
        ['img' => 'group', 'titolo' => 'Tavolata', 'alt' => 'Amici attorno a un tavolo con burger e contorni'],
        ['img' => 'fries', 'titolo' => 'Patatine', 'alt' => 'Cestino di patatine fritte dorate'],
        ['img' => 'man-burger', 'titolo' => 'Fame vera', 'alt' => 'Ragazzo che mangia un burger con patatine'],
        ['img' => 'chicken', 'titolo' => 'Pollo Sano', 'alt' => 'Panino con pollo fritto croccante e coleslaw'],
        ['img' => 'pub-music', 'titolo' => 'Live music', 'alt' => 'Musicisti che suonano dal vivo in un pub'],
        ['img' => 'hand-burger', 'titolo' => 'Fatto a mano', 'alt' => 'Mano che tiene un hamburger con patatine'],
        ['img' => 'beer-glasses', 'titolo' => 'Cin cin', 'alt' => 'Tre bicchieri di birra artigianale sul tavolo'],
        ['img' => 'brownie', 'titolo' => 'Brownie', 'alt' => 'Brownie al cioccolato con salsa calda'],
        ['img' => 'pub-interior', 'titolo' => 'La sera', 'alt' => 'Bancone del pub illuminato da lampadine calde'],
    ],

    // Domande frequenti (pagina /faq, con dati strutturati per Google)
    'faq' => [
        ['d' => 'Come posso prenotare un tavolo?', 'r' => 'Puoi prenotare dalla pagina Prenota del sito: ricevi subito una email di riepilogo e una seconda email quando confermiamo. In alternativa puoi inviarci la richiesta su WhatsApp o chiamarci al ' . cfg('site.phone') . '.'],
        ['d' => 'Avete opzioni vegetariane e senza glutine?', 'r' => 'Sì. Nel menù trovi i piatti vegetariani e vegani segnalati, il burger Antidoto Veg e il pane senza glutine per tutti i burger (con un piccolo supplemento). Abbiamo anche birra senza glutine. Segnalaci sempre intolleranze e allergie: in cucina usiamo anche prodotti con glutine, quindi non possiamo escludere contaminazioni.'],
        ['d' => 'Dove trovo l\'elenco degli allergeni?', 'r' => 'Ogni piatto del menù riporta i numeri degli allergeni secondo il Regolamento UE 1169/2011, con la legenda in fondo alla pagina. Per qualsiasi dubbio chiedi al personale.'],
        ['d' => 'Come funziona l\'ordinazione dal tavolo con il QR code?', 'r' => 'Su ogni tavolo trovi un QR code: inquadralo con la fotocamera del telefono, scegli i piatti, personalizzali togliendo o aggiungendo ingredienti e invia l\'ordine. Lo staff lo conferma e puoi seguirne lo stato dal telefono. Puoi fare più ordini durante la serata. Il conto si paga alla cassa.'],
        ['d' => 'Posso pagare con carta?', 'r' => 'Sì, alla cassa accettiamo contanti, bancomat, carte di credito e pagamenti contactless.'],
        ['d' => 'Avete posti all\'aperto?', 'r' => 'Sì, nella bella stagione abbiamo tavoli all\'aperto. Quando prenoti puoi indicare se preferisci stare dentro o fuori.'],
        ['d' => 'C\'è un numero massimo di persone per prenotazione?', 'r' => 'No: accogliamo volentieri anche gruppi numerosi, compleanni e feste. Per tavolate molto grandi ti ricontattiamo per organizzare al meglio.'],
        ['d' => 'Fate asporto?', 'r' => 'Puoi chiamarci e passare a ritirare. Presto potrai ordinare l\'asporto direttamente dal sito.'],
    ],

    // Posizioni aperte (pagina /lavora-con-noi)
    'lavoro' => [
        ['ruolo' => 'Cameriere/a di sala', 'tipo' => 'Part-time serale e weekend', 'testo' => 'Sorriso, energia e voglia di stare tra la gente. Esperienza gradita ma non indispensabile.'],
        ['ruolo' => 'Addetto/a alla griglia', 'tipo' => 'Full-time', 'testo' => 'Conosci la piastra e i tempi di cottura? Cerchiamo chi ama fare burger fatti bene.'],
        ['ruolo' => 'Barista / spillatore', 'tipo' => 'Part-time serale', 'testo' => 'Spillatura, cocktail classici e gestione del bancone nelle serate più movimentate.'],
    ],
];
