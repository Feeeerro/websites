<?php
/**
 * ============================================================
 *  MENÙ — Farmacia dei Sani
 * ============================================================
 *  Questo file alimenta sia la pagina /menu sia l'ordinazione al tavolo.
 *
 *  Come modificare:
 *   - 'prezzo' è in CENTESIMI (1050 = 10,50 €)
 *   - 'id' deve essere unico e non va cambiato dopo la pubblicazione
 *   - 'ingredienti': ingredienti che il cliente può togliere quando ordina
 *   - 'extra': chiavi della lista $extra qui sotto (aggiunte a pagamento)
 *   - 'allergeni': numeri secondo il Reg. UE 1169/2011 (vedi lista)
 *   - 'tag': veg, vegan, gf (senza glutine), gf_opt (disponibile senza glutine),
 *            spicy (piccante), best (il più amato), local (tipico abruzzese)
 *   - 'disponibile' => false nasconde il piatto dall'ordinazione (es. esaurito)
 */

$allergeni = [
    1 => 'Glutine', 2 => 'Crostacei', 3 => 'Uova', 4 => 'Pesce', 5 => 'Arachidi',
    6 => 'Soia', 7 => 'Latte', 8 => 'Frutta a guscio', 9 => 'Sedano', 10 => 'Senape',
    11 => 'Sesamo', 12 => 'Solfiti', 13 => 'Lupini', 14 => 'Molluschi',
];

$extra = [
    'bacon'     => ['nome' => 'Bacon croccante', 'prezzo' => 150],
    'cheddar'   => ['nome' => 'Cheddar', 'prezzo' => 100],
    'uovo'      => ['nome' => 'Uovo all\'occhio di bue', 'prezzo' => 100],
    'cipolla_c' => ['nome' => 'Cipolla caramellata', 'prezzo' => 100],
    'jalapenos' => ['nome' => 'Jalapeños', 'prezzo' => 80],
    'avocado'   => ['nome' => 'Avocado', 'prezzo' => 150],
    'carne'     => ['nome' => 'Doppia carne', 'prezzo' => 350],
    'pane_gf'   => ['nome' => 'Pane senza glutine', 'prezzo' => 150],
    'salsa'     => ['nome' => 'Salsa extra', 'prezzo' => 50],
    'patatine'  => ['nome' => 'Contorno di patatine', 'prezzo' => 250],
];

$burgerExtra = ['bacon', 'cheddar', 'uovo', 'cipolla_c', 'jalapenos', 'avocado', 'carne', 'pane_gf', 'patatine'];

$categorie = [
    [
        'id' => 'burger',
        'nome' => 'Burger',
        'sottotitolo' => 'Le nostre ricette',
        'descrizione' => 'Carne di Scottona macinata ogni giorno, pane brioche al sesamo sfornato per noi. Cottura media, se la preferisci diversa diccelo nelle note.',
        'icona' => 'burger',
        'voci' => [
            [
                'id' => 'ricetta-classica', 'nome' => 'Ricetta Classica', 'prezzo' => 1050,
                'desc' => 'Scottona 180 g, cheddar, lattuga, pomodoro, cipolla rossa e salsa della casa.',
                'ingredienti' => ['Cheddar', 'Lattuga', 'Pomodoro', 'Cipolla rossa', 'Salsa della casa'],
                'extra' => $burgerExtra, 'allergeni' => [1, 3, 7, 10, 11], 'tag' => ['gf_opt'], 'img' => 'burger-classico',
            ],
            [
                'id' => 'dose-doppia', 'nome' => 'Dose Doppia', 'prezzo' => 1300,
                'desc' => 'Doppio smash burger 2×100 g, doppio cheddar fuso, cetriolini, cipolla e salsa burger.',
                'ingredienti' => ['Cheddar', 'Cetriolini', 'Cipolla', 'Salsa burger'],
                'extra' => $burgerExtra, 'allergeni' => [1, 3, 7, 10, 11], 'tag' => ['best', 'gf_opt'], 'img' => 'burger-dark',
            ],
            [
                'id' => 'il-ricostituente', 'nome' => 'Il Ricostituente', 'prezzo' => 1350,
                'desc' => 'Scottona 180 g, bacon croccante, uovo all\'occhio di bue, cheddar e salsa BBQ affumicata.',
                'ingredienti' => ['Bacon', 'Uovo', 'Cheddar', 'Salsa BBQ'],
                'extra' => $burgerExtra, 'allergeni' => [1, 3, 7, 10, 11, 12], 'tag' => ['gf_opt'], 'img' => 'burger-doppio',
            ],
            [
                'id' => 'sciroppo-della-nonna', 'nome' => 'Sciroppo della Nonna', 'prezzo' => 1400,
                'desc' => 'Scottona 180 g, guanciale croccante, scamorza affumicata, cipolla caramellata e salsa miele e senape.',
                'ingredienti' => ['Guanciale', 'Scamorza affumicata', 'Cipolla caramellata', 'Salsa miele e senape'],
                'extra' => $burgerExtra, 'allergeni' => [1, 3, 7, 10, 11], 'tag' => ['local', 'gf_opt'], 'img' => 'burger-gourmet',
            ],
            [
                'id' => 'effetto-collaterale', 'nome' => 'Effetto Collaterale', 'prezzo' => 1250,
                'desc' => 'Scottona 180 g, pepper jack, jalapeños, anelli di cipolla croccanti e salsa chipotle. Piccante sul serio.',
                'ingredienti' => ['Pepper jack', 'Jalapeños', 'Anelli di cipolla', 'Salsa chipotle'],
                'extra' => $burgerExtra, 'allergeni' => [1, 3, 7, 10, 11], 'tag' => ['spicy'], 'img' => 'burger-onion',
            ],
            [
                'id' => 'antidoto-veg', 'nome' => 'Antidoto Veg', 'prezzo' => 1100,
                'desc' => 'Burger di ceci e zucchine fatto da noi, cheddar, lattuga, pomodoro e maionese allo yogurt.',
                'ingredienti' => ['Cheddar', 'Lattuga', 'Pomodoro', 'Maionese allo yogurt'],
                'extra' => ['cheddar', 'cipolla_c', 'jalapenos', 'avocado', 'pane_gf', 'patatine'],
                'allergeni' => [1, 3, 7, 11], 'tag' => ['veg', 'gf_opt'], 'img' => 'burger-veg',
            ],
            [
                'id' => 'placebo-kids', 'nome' => 'Placebo Kids', 'prezzo' => 750,
                'desc' => 'Per i più piccoli: burger 100 g, cheddar e ketchup, con patatine.',
                'ingredienti' => ['Cheddar', 'Ketchup'],
                'extra' => ['bacon', 'pane_gf'], 'allergeni' => [1, 7, 11], 'tag' => ['gf_opt'], 'img' => null,
            ],
        ],
    ],
    [
        'id' => 'chicken-panini',
        'nome' => 'Chicken & Panini',
        'sottotitolo' => 'Croccanti e golosi',
        'descrizione' => 'Pollo marinato 24 ore e fritto al momento, e i panini della tradizione abruzzese.',
        'icona' => 'chicken',
        'voci' => [
            [
                'id' => 'pollo-sano', 'nome' => 'Pollo Sano', 'prezzo' => 1150,
                'desc' => 'Sovracoscia di pollo fritta croccante, coleslaw, cetriolini e salsa honey mustard.',
                'ingredienti' => ['Coleslaw', 'Cetriolini', 'Salsa honey mustard'],
                'extra' => ['bacon', 'cheddar', 'jalapenos', 'avocado', 'pane_gf', 'patatine'],
                'allergeni' => [1, 3, 7, 10, 11], 'tag' => ['best'], 'img' => 'chicken',
            ],
            [
                'id' => 'panino-porchetta', 'nome' => 'Panino con Porchetta', 'prezzo' => 950,
                'desc' => 'Porchetta abruzzese tagliata al coltello, scamorza, rucola e salsa verde.',
                'ingredienti' => ['Scamorza', 'Rucola', 'Salsa verde'],
                'extra' => ['pane_gf', 'patatine', 'salsa'], 'allergeni' => [1, 7], 'tag' => ['local', 'gf_opt'], 'img' => null,
            ],
            [
                'id' => 'chicken-strips', 'nome' => 'Chicken Strips (6 pz)', 'prezzo' => 800,
                'desc' => 'Straccetti di pollo impanati con corn flakes, con salsa a scelta da indicare nelle note.',
                'ingredienti' => [], 'extra' => ['salsa', 'patatine'], 'allergeni' => [1, 3, 7], 'tag' => [], 'img' => null,
            ],
        ],
    ],
    [
        'id' => 'fritti-sfizi',
        'nome' => 'Fritti & Sfizi',
        'sottotitolo' => 'Pronto soccorso',
        'descrizione' => 'Da dividere (o anche no). Fritti in olio di semi di girasole alto oleico.',
        'icona' => 'fries',
        'voci' => [
            [
                'id' => 'patatine', 'nome' => 'Patatine classiche', 'prezzo' => 400,
                'desc' => 'Patate con la buccia tagliate e fritte da noi, sale e rosmarino.',
                'ingredienti' => ['Rosmarino'], 'extra' => ['salsa'], 'allergeni' => [], 'tag' => ['veg', 'vegan'], 'img' => 'fries',
            ],
            [
                'id' => 'patatine-cheddar-bacon', 'nome' => 'Patatine cheddar & bacon', 'prezzo' => 650,
                'desc' => 'Le nostre patatine con salsa al cheddar, bacon croccante ed erba cipollina.',
                'ingredienti' => ['Bacon', 'Erba cipollina'], 'extra' => ['jalapenos'], 'allergeni' => [7], 'tag' => ['best'], 'img' => 'fries-ketchup',
            ],
            [
                'id' => 'arrosticini', 'nome' => 'Arrosticini di pecora (10 pz)', 'prezzo' => 1200,
                'desc' => 'Il classico d\'Abruzzo, cotti alla brace e serviti con pane e olio.',
                'ingredienti' => ['Pane e olio'], 'extra' => [], 'allergeni' => [], 'tag' => ['local', 'gf'], 'img' => null,
            ],
            [
                'id' => 'anelli-cipolla', 'nome' => 'Anelli di cipolla', 'prezzo' => 500,
                'desc' => 'Cipolla dorata in pastella alla birra, con salsa BBQ.',
                'ingredienti' => ['Salsa BBQ'], 'extra' => ['salsa'], 'allergeni' => [1, 12], 'tag' => ['veg'], 'img' => null,
            ],
            [
                'id' => 'olive-ascolane', 'nome' => 'Olive all\'ascolana (8 pz)', 'prezzo' => 550,
                'desc' => 'Ripiene di carne e fritte al momento.',
                'ingredienti' => [], 'extra' => [], 'allergeni' => [1, 3, 7, 9], 'tag' => [], 'img' => null,
            ],
            [
                'id' => 'nachos', 'nome' => 'Nachos della casa', 'prezzo' => 700,
                'desc' => 'Tortilla chips di mais, salsa al cheddar, guacamole, pico de gallo e jalapeños.',
                'ingredienti' => ['Guacamole', 'Pico de gallo', 'Jalapeños'], 'extra' => ['bacon'], 'allergeni' => [7], 'tag' => ['veg', 'gf'], 'img' => null,
            ],
        ],
    ],
    [
        'id' => 'insalate',
        'nome' => 'Insalate',
        'sottotitolo' => 'Per i più sani',
        'descrizione' => 'Fresche, abbondanti e preparate al momento.',
        'icona' => 'salad',
        'voci' => [
            [
                'id' => 'caesar-sana', 'nome' => 'Caesar Sana', 'prezzo' => 1000,
                'desc' => 'Lattuga romana, pollo alla piastra, crostini, scaglie di grana e salsa caesar.',
                'ingredienti' => ['Crostini', 'Grana', 'Salsa caesar'], 'extra' => ['bacon', 'avocado', 'uovo'],
                'allergeni' => [1, 3, 4, 7, 10], 'tag' => [], 'img' => 'salad',
            ],
            [
                'id' => 'insalata-farmacista', 'nome' => 'Insalata del Farmacista', 'prezzo' => 950,
                'desc' => 'Misticanza, ceci croccanti, avocado, pomodorini, semi misti e vinaigrette agli agrumi.',
                'ingredienti' => ['Ceci croccanti', 'Avocado', 'Pomodorini', 'Semi misti'], 'extra' => [],
                'allergeni' => [11], 'tag' => ['veg', 'vegan', 'gf'], 'img' => null,
            ],
        ],
    ],
    [
        'id' => 'dolci',
        'nome' => 'Dolci',
        'sottotitolo' => 'La medicina più dolce',
        'descrizione' => 'Fatti in casa ogni giorno.',
        'icona' => 'dessert',
        'voci' => [
            [
                'id' => 'brownie', 'nome' => 'Brownie caldo con gelato', 'prezzo' => 600,
                'desc' => 'Brownie al cioccolato fondente con gelato fiordilatte e salsa al cioccolato.',
                'ingredienti' => ['Gelato', 'Salsa al cioccolato'], 'extra' => [], 'allergeni' => [1, 3, 7, 8], 'tag' => ['veg'], 'img' => 'brownie',
            ],
            [
                'id' => 'cheesecake', 'nome' => 'Cheesecake ai frutti rossi', 'prezzo' => 550,
                'desc' => 'Base croccante, crema al formaggio e coulis di frutti rossi.',
                'ingredienti' => [], 'extra' => [], 'allergeni' => [1, 3, 7], 'tag' => ['veg'], 'img' => null,
            ],
            [
                'id' => 'tiramisu', 'nome' => 'Tiramisù della casa', 'prezzo' => 550,
                'desc' => 'Savoiardi, caffè e crema al mascarpone, come una volta.',
                'ingredienti' => [], 'extra' => [], 'allergeni' => [1, 3, 7], 'tag' => ['veg'], 'img' => null,
            ],
        ],
    ],
    [
        'id' => 'birre',
        'nome' => 'Birre',
        'sottotitolo' => 'Alla spina e in bottiglia',
        'descrizione' => 'Spine sempre fresche e una selezione di birre artigianali che cambia spesso: chiedi al banco le novità.',
        'icona' => 'beer',
        'voci' => [
            ['id' => 'bionda-04', 'nome' => 'Bionda della casa · 0,4 L', 'prezzo' => 500, 'desc' => 'Lager chiara, fresca e beverina. 4,8% vol.', 'ingredienti' => [], 'extra' => [], 'allergeni' => [1], 'tag' => ['best'], 'img' => 'beer-glass'],
            ['id' => 'rossa-04', 'nome' => 'Rossa doppio malto · 0,4 L', 'prezzo' => 600, 'desc' => 'Note di caramello e frutta secca. 7% vol.', 'ingredienti' => [], 'extra' => [], 'allergeni' => [1], 'tag' => [], 'img' => null],
            ['id' => 'ipa-04', 'nome' => 'IPA artigianale · 0,4 L', 'prezzo' => 650, 'desc' => 'Luppolata, agrumata, con finale amaro. 6,2% vol.', 'ingredienti' => [], 'extra' => [], 'allergeni' => [1], 'tag' => [], 'img' => null],
            ['id' => 'weiss-05', 'nome' => 'Weiss · 0,5 L', 'prezzo' => 600, 'desc' => 'Birra di frumento non filtrata, morbida e speziata. 5,3% vol.', 'ingredienti' => [], 'extra' => [], 'allergeni' => [1], 'tag' => [], 'img' => null],
            ['id' => 'birra-gf', 'nome' => 'Birra senza glutine · 33 cl', 'prezzo' => 550, 'desc' => 'Lager in bottiglia, gluten free certificata.', 'ingredienti' => [], 'extra' => [], 'allergeni' => [], 'tag' => ['gf'], 'img' => null],
            ['id' => 'birra-analcolica', 'nome' => 'Birra analcolica · 33 cl', 'prezzo' => 450, 'desc' => 'Tutto il gusto, 0,0% vol.', 'ingredienti' => [], 'extra' => [], 'allergeni' => [1], 'tag' => [], 'img' => null],
        ],
    ],
    [
        'id' => 'bevande',
        'nome' => 'Cocktail & Bevande',
        'sottotitolo' => 'Per brindare',
        'descrizione' => 'Drink classici, bibite e il digestivo per chiudere in bellezza.',
        'icona' => 'drink',
        'voci' => [
            ['id' => 'spritz', 'nome' => 'Spritz', 'prezzo' => 600, 'desc' => 'Aperol o Campari, prosecco e soda.', 'ingredienti' => [], 'extra' => [], 'allergeni' => [12], 'tag' => [], 'img' => null],
            ['id' => 'gin-tonic', 'nome' => 'Gin Tonic', 'prezzo' => 800, 'desc' => 'Gin selezionato e acqua tonica premium.', 'ingredienti' => [], 'extra' => [], 'allergeni' => [], 'tag' => [], 'img' => null],
            ['id' => 'centerba', 'nome' => 'Centerba / Genziana', 'prezzo' => 350, 'desc' => 'Il digestivo d\'Abruzzo, alla salute!', 'ingredienti' => [], 'extra' => [], 'allergeni' => [], 'tag' => ['local'], 'img' => null],
            ['id' => 'bibita', 'nome' => 'Bibite in lattina · 33 cl', 'prezzo' => 300, 'desc' => 'Cola, cola zero, aranciata, tè freddo: indica quale nelle note.', 'ingredienti' => [], 'extra' => [], 'allergeni' => [], 'tag' => [], 'img' => null],
            ['id' => 'acqua', 'nome' => 'Acqua minerale · 0,75 L', 'prezzo' => 250, 'desc' => 'Naturale o frizzante.', 'ingredienti' => [], 'extra' => [], 'allergeni' => [], 'tag' => [], 'img' => null],
        ],
    ],
];

return [
    'allergeni' => $allergeni,
    'extra' => $extra,
    'categorie' => $categorie,
    'tag_labels' => [
        'veg' => 'Vegetariano',
        'vegan' => 'Vegano',
        'gf' => 'Senza glutine',
        'gf_opt' => 'Anche senza glutine',
        'spicy' => 'Piccante',
        'best' => 'Il più amato',
        'local' => 'Tipico abruzzese',
    ],
];
