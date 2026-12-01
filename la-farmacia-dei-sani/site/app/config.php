<?php
/**
 * ============================================================
 *  CONFIGURAZIONE DEL SITO — Farmacia dei Sani
 * ============================================================
 *  Questo è l'unico file da modificare per adattare il sito:
 *  contatti, orari, dati legali, email, database.
 *  Dopo il deploy su Hostinger ricorda di:
 *   - impostare 'demo' => false
 *   - impostare 'base_url' con il dominio reale (https://...)
 *   - configurare la sezione 'mail' (consigliato 'smtp')
 *   - (opzionale) passare il database a MySQL
 */

return [

    // In modalità demo le email NON vengono inviate ma salvate in /data/mail.log
    // e compaiono piccole note sui contenuti di esempio.
    'demo' => true,

    // Indirizzo pubblico del sito, SENZA slash finale (es. https://www.farmaciadeisani.it)
    'base_url' => 'http://localhost:8000',

    'site' => [
        'name'        => 'Farmacia dei Sani',
        'legal_name'  => 'Farmacia dei Sani – Pub & Burger',
        'tagline'     => 'Pub · Burger · Birre alla spina',
        'phone'       => '327 067 1600',          // come viene mostrato
        'phone_raw'   => '+393270671600',         // per i link "chiama"
        'whatsapp'    => '393270671600',          // solo cifre, con prefisso 39
        'email'       => 'info@farmaciadeisani.it', // email pubblica (DA SOSTITUIRE)
        'street'      => 'Piazzale Guglielmo Marconi, 65',
        'city'        => 'Chieti',
        'zip'         => '66100',
        'province'    => 'CH',
        'region'      => 'Abruzzo',
        'country'     => 'IT',
        'maps_query'  => 'Farmacia dei Sani, Piazzale Guglielmo Marconi 65, 66100 Chieti',
        'instagram'   => 'https://www.instagram.com/farmacia.dei.sani/',
        'facebook'    => 'https://www.facebook.com/farmacia.dei.sani.chieti/',
        // Link "Scrivi una recensione" della scheda Google Business (da Google Business > Chiedi recensioni)
        'google_review_url' => 'https://www.google.com/maps/search/?api=1&query=Farmacia+dei+Sani+Chieti',
        'google_rating'     => '4,8',   // valutazione media mostrata (aggiornala a mano)
        'google_reviews'    => '120',   // numero recensioni mostrato
        'followers'         => '2.600',
        'price_range' => '€€',
        'founded'     => '2019',
    ],

    // Dati obbligatori nel footer e nella privacy policy (DA COMPILARE)
    'legal' => [
        'company' => '[RAGIONE SOCIALE]',
        'vat'     => '[P.IVA 00000000000]',
        'address' => '[SEDE LEGALE]',
        'pec'     => '[PEC]',
    ],

    // Orari di apertura. Chiave: 0 = domenica, 1 = lunedì ... 6 = sabato.
    // Ogni giorno è una lista di fasce [apertura, chiusura]. Una chiusura dopo la mezzanotte
    // (es. '01:00') viene considerata del giorno successivo. Lista vuota = chiuso.
    'hours' => [
        1 => [],                                   // lunedì: chiuso
        2 => [['19:00', '01:00']],
        3 => [['19:00', '01:00']],
        4 => [['19:00', '01:00']],
        5 => [['19:00', '02:00']],
        6 => [['12:30', '15:00'], ['19:00', '02:00']],
        0 => [['12:30', '15:00'], ['19:00', '01:00']],
    ],

    'booking' => [
        'slot_minutes'      => 30,   // intervallo tra gli orari prenotabili
        'last_slot_before'  => 60,   // ultimo orario prenotabile: X minuti prima della chiusura
        'max_days_ahead'    => 90,   // fino a quanti giorni in anticipo si può prenotare
    ],

    'ordering' => [
        // Se un tavolo non riceve ordini per più di queste ore, al prossimo QR scansionato
        // parte una nuova comitiva (i telefoni non vedono più gli ordini precedenti).
        // Normalmente la comitiva si chiude prima, quando lo staff chiude il conto.
        'session_timeout_hours' => 3,
    ],

    // Google Analytics 4 (es. 'G-XXXXXXXXXX'). Vuoto = disattivato.
    // Viene caricato SOLO se il visitatore accetta i cookie statistici.
    'analytics' => [
        'ga_id' => '',
    ],

    'mail' => [
        // 'log'  = non invia, scrive in /data/mail.log (per la demo)
        // 'mail' = funzione mail() di PHP (funziona su Hostinger, ma può finire in spam)
        // 'smtp' = consigliato: casella email creata su Hostinger
        'transport'     => 'log',
        'from'          => 'prenotazioni@farmaciadeisani.it',
        'from_name'     => 'Farmacia dei Sani',
        'restaurant_to' => 'info@farmaciadeisani.it', // dove arrivano prenotazioni e candidature
        'smtp' => [
            'host'   => 'smtp.hostinger.com',
            'port'   => 465,          // 465 = SSL
            'user'   => 'prenotazioni@farmaciadeisani.it',
            'pass'   => '',           // password della casella email
        ],
    ],

    'db' => [
        // 'sqlite' = file locale, zero configurazione (va bene anche su Hostinger)
        // 'mysql'  = database creato dal pannello Hostinger (hPanel > Database MySQL)
        'driver'      => 'sqlite',
        'sqlite_path' => __DIR__ . '/../data/database.sqlite',
        'host'        => 'localhost',
        'name'        => '',
        'user'        => '',
        'pass'        => '',
    ],
];
