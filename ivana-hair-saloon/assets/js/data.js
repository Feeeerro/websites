/* Dati del sito — unico punto da modificare per contenuti, prezzi e foto.
   NOTA DEMO: servizi, prezzi, prodotti e team (tranne Ivana) sono di esempio.
   Recensioni, orari, indirizzo e valutazione provengono dalla scheda Google. */

const img = (id, w = 900) => `https://images.unsplash.com/photo-${id}?auto=format&fit=crop&w=${w}&q=72`;

const SITE = {
  name: "Ivana Martino Parrucchieri & Boutique",
  address: "Viale Abruzzo 55, 66100 Chieti (CH)",
  phone: "340 883 9178",
  phoneIntl: "+393408839178",
  whatsapp: "393408839178",
  email: "ivanamartino32@gmail.com",
  facebook: "https://www.facebook.com/ivanaparrucchieri/",
  maps: "https://www.google.com/maps/place/Ivana+Martino+Parrucchieri+%26+Boutique/@42.3557751,14.1388098,17z",
  mapsEmbed: "https://www.google.com/maps?q=Ivana+Martino+Parrucchieri+%26+Boutique,+Viale+Abruzzo,+Chieti&z=16&output=embed",
  rating: "4,8",
  reviewsCount: 72,
  coupon: { code: "BENVENUTA10", pct: 10 },
  // 0 = domenica … 6 = sabato. Intervalli [apertura, chiusura] in ore.
  hours: {
    0: [],
    1: [[16, 20]],
    2: [[9, 13], [15, 20]],
    3: [[9, 13], [15, 20]],
    4: [[9, 13], [15, 20]],
    5: [[9, 20]],
    6: [[9, 20]]
  },
  hoursLabel: [
    ["Lunedì", "16:00 – 20:00"],
    ["Martedì – Giovedì", "9:00 – 13:00 · 15:00 – 20:00"],
    ["Venerdì – Sabato", "9:00 – 20:00"],
    ["Domenica", "Chiuso"]
  ],
  // Versione compatta per il footer (una riga per voce)
  hoursShort: [
    ["Lun", "16:00–20:00"],
    ["Mar–Gio", "9:00–13:00 · 15:00–20:00"],
    ["Ven–Sab", "9:00–20:00"],
    ["Dom", "Chiuso"]
  ]
};

const IMG = {
  heroSalone: "1470259078422-826894b933aa",
  salone: "1521590832167-7bcbfaa6381f",
  booking: "1617690825153-8bb0a8e3c911",
  heroBoutique: "1668952135120-7d997b1b3778",
  boutique: "1441984904996-e0b6ba687e04",
  rack: "1603400521630-9f2de124b33b",
  gift: "1513201099705-a9746e1e201f"
};

const SERVICE_CATS = [
  { id: "taglio", name: "Taglio & Piega", img: "1634449571010-02389ed0f9b0", from: 18 },
  { id: "colore", name: "Colore", img: "1605980766335-d3a41c7332a1", from: 35 },
  { id: "trattamenti", name: "Trattamenti", img: "1580618672591-eb180b1a973f", from: 15 },
  { id: "sposa", name: "Sposa & Cerimonia", img: "1549236177-77e8271c34b6", from: 40 },
  { id: "extension", name: "Extension", img: "1785456463151-623876d5b7af", from: 120 },
  { id: "beauty", name: "Make-up & Estetica", img: "1712641970787-e178ca70c6c4", from: 12 }
];

// min = durata in minuti (usata dal calendario prenotazioni)
const SERVICES = [
  { id: "piega", cat: "taglio", name: "Piega", desc: "Liscia, mossa o voluminosa", min: 30, price: 18 },
  { id: "taglio-piega", cat: "taglio", name: "Taglio + piega", desc: "Consulenza, taglio su misura e styling", min: 60, price: 38 },
  { id: "taglio-frangia", cat: "taglio", name: "Ritocco frangia", desc: "Tra un taglio e l'altro", min: 30, price: 8 },
  { id: "colore-base", cat: "colore", name: "Colore", desc: "Radici o colore completo", min: 90, price: 35 },
  { id: "balayage", cat: "colore", name: "Balayage / schiariture", desc: "Sfumature naturali fatte a mano", min: 150, price: 85 },
  { id: "french-blending", cat: "colore", name: "French blending", desc: "Per fondere e illuminare i capelli grigi", min: 150, price: 95 },
  { id: "tonalizzante", cat: "colore", name: "Tonalizzante + gloss", desc: "Riflessi e lucentezza", min: 60, price: 25 },
  { id: "ricostruzione", cat: "trattamenti", name: "Ricostruzione profonda", desc: "Per capelli sfibrati o trattati", min: 60, price: 30 },
  { id: "cute", cat: "trattamenti", name: "Rituale cute & relax", desc: "Detersione, massaggio e maschera", min: 30, price: 15 },
  { id: "lisciante", cat: "trattamenti", name: "Trattamento lisciante", desc: "Disciplina il crespo per settimane", min: 150, price: 110 },
  { id: "raccolto", cat: "sposa", name: "Raccolto / acconciatura", desc: "Per cerimonie ed eventi", min: 60, price: 40 },
  { id: "sposa", cat: "sposa", name: "Acconciatura sposa", desc: "Con prova inclusa", min: 120, price: 150 },
  { id: "ext-consulenza", cat: "extension", name: "Consulenza extension", desc: "Scelta di metodo, colore e lunghezza", min: 30, price: 0 },
  { id: "ext-applicazione", cat: "extension", name: "Applicazione extension", desc: "Preventivo personalizzato", min: 150, price: 120 },
  { id: "makeup", cat: "beauty", name: "Make-up giorno / sera", desc: "Trucco su misura per l'occasione", min: 60, price: 35 },
  { id: "sopracciglia", cat: "beauty", name: "Design sopracciglia", desc: "Forma e definizione", min: 30, price: 12 },
  { id: "manicure", cat: "beauty", name: "Manicure", desc: "Con smalto semipermanente", min: 60, price: 25 }
];

const TEAM = [
  { id: "ivana", name: "Ivana Martino", role: "Titolare · Hair stylist", img: null, books: true },
  { id: "giulia", name: "Giulia", role: "Colorista", img: "1596897292435-b7a61fabcfbe", books: true },
  { id: "martina", name: "Martina", role: "Stylist · Sposa", img: "1704054006064-2c5b922e7a1e", books: true },
  { id: "sara", name: "Sara", role: "Make-up & Estetica", img: "1775567991644-977acbc641fc", books: false }
];

// Recensioni reali dalla scheda Google (nov. 2026)
const REVIEWS = [
  { name: "Patrizia O.", when: "10 mesi fa", text: "Ivana è una parrucchiera fantastica: professionale, gentile e sempre disponibile. Lei e il suo staff fin dal primo momento ti fanno sentire accolta, coccolata e ascoltata. Il salone è curato e rilassante, e oltre ai servizi per i capelli offre anche una bellissima selezione di abbigliamento. Un'esperienza completa di benessere e stile. Consigliatissimo!" },
  { name: "Daniela M.", when: "7 mesi fa", text: "Una coccola per l'anima e per il corpo, un luogo dove sentirsi consigliata, seguita e curata dalla testa ai piedi, tutto con stile ed eleganza, il mio momento di relax che rigenera e dona positività. Il posto dove sentirti \"donna\". Grazie Ivana" },
  { name: "Iva T.", when: "5 mesi fa", text: "Bellissima location e meravigliosa boutique, raffinata e sofisticata. Ivana e il suo staff ti mettono subito a tuo agio, ti coccolano, e sono tutti molto competenti e professionali. Non sono di Chieti, ma sono rimasta veramente soddisfatta. Consigliatissimo" },
  { name: "BIO TRSP", when: "3 mesi fa", text: "Consiglio vivamente questo negozio! È un posto davvero completo, dove si trova un po' di tutto: abbigliamento, parrucchiere, trucco ed estetica. Mi sono trovata benissimo, il personale è gentile, professionale e sempre disponibile. È il posto perfetto per prendersi cura di sé e fare anche un po' di shopping. Tornerò sicuramente!" },
  { name: "Pierpaolo N.", when: "3 mesi fa", text: "È un posto completo, negozio pieno di servizi dal parrucchiere estetista e boutique di vestiti meravigliosi. Personale molto cordiale e disponibile" }
];

const CATS = {
  capelli: ["Shampoo", "Balsami & Maschere", "Styling", "Accessori"],
  boutique: ["Capispalla", "Abiti", "Maglieria", "Borse", "Accessori"]
};
const SIZES = ["S", "M", "L", "XL"];

const PRODUCTS = [
  // ---- Capelli ----
  { id: "shampoo-idratante", dept: "capelli", cat: "Shampoo", name: "Shampoo Idratante", price: 18, img: "1747858989102-cca0f4dc4a11", tag: "Più amato", desc: "Deterge con delicatezza e restituisce morbidezza ai capelli secchi. Formato 250 ml." },
  { id: "duo-nutriente", dept: "capelli", cat: "Shampoo", name: "Duo Shampoo + Balsamo Nutriente", price: 34, img: "1771535626784-7de36a960c1a", tag: "Novità", desc: "La coppia per la routine quotidiana: nutre, districa e illumina. 2 × 250 ml." },
  { id: "shampoo-silver", dept: "capelli", cat: "Shampoo", name: "Shampoo Silver Anti-Giallo", price: 19, img: "1597931752949-98c74b5b159f", desc: "Neutralizza i riflessi gialli su biondi, grigi e schiariture. 250 ml." },
  { id: "balsamo-districante", dept: "capelli", cat: "Balsami & Maschere", name: "Balsamo Districante", price: 19, img: "1786725009844-3daea6bd1fb0", desc: "Scioglie i nodi senza appesantire, per lunghezze setose. 200 ml." },
  { id: "maschera-ricostruzione", dept: "capelli", cat: "Balsami & Maschere", name: "Maschera Ricostruzione", price: 26, img: "1631729371254-42c2892f0e6e", tag: "Più amato", desc: "Trattamento intensivo settimanale per capelli sfibrati o colorati. 200 ml." },
  { id: "olio-illuminante", dept: "capelli", cat: "Styling", name: "Olio Illuminante", price: 24, img: "1574670700790-fa314ab37787", desc: "Poche gocce sulle punte per luce e morbidezza immediata. 50 ml." },
  { id: "spray-termoprotettore", dept: "capelli", cat: "Styling", name: "Spray Termoprotettore", price: 17, img: "1624939461078-66a124b3539c", desc: "Protegge da phon e piastra fino a 230 °C. 150 ml." },
  { id: "kit-colore", dept: "capelli", cat: "Balsami & Maschere", name: "Kit Mantenimento Colore", price: 42, img: "1610705267928-1b9f2fa7f1c5", tag: "Novità", desc: "Shampoo e maschera per prolungare brillantezza e durata del colore." },
  { id: "set-spazzole", dept: "capelli", cat: "Accessori", name: "Set Spazzole Professionali", price: 29, img: "1595475884562-073c30d45670", desc: "Le spazzole che usiamo in salone per pieghe a regola d'arte." },
  // ---- Boutique ----
  { id: "cappotto-lungo", dept: "boutique", cat: "Capispalla", name: "Cappotto Lungo Sartoriale", price: 189, img: "1668952135120-7d997b1b3778", tag: "Novità", sizes: SIZES, desc: "Linea dritta e spalla morbida, in misto lana. Il capospalla che veste ogni look." },
  { id: "cappotto-cammello", dept: "boutique", cat: "Capispalla", name: "Cappotto Cammello", price: 175, img: "1622018168951-9381b60507b2", tag: "Più amato", sizes: SIZES, desc: "Il classico senza tempo in color cammello, caldo e leggero." },
  { id: "blazer-grigio", dept: "boutique", cat: "Capispalla", name: "Blazer Grigio Perla", price: 119, img: "1608234808654-2a8875faa7fd", sizes: SIZES, desc: "Taglio maschile e vestibilità rilassata: dall'ufficio all'aperitivo." },
  { id: "abito-avorio", dept: "boutique", cat: "Abiti", name: "Abito Avorio", price: 95, img: "1659522761084-79196b64abe4", tag: "Novità", sizes: SIZES, desc: "Tessuto fluido e linea pulita, per le occasioni che contano." },
  { id: "abito-salvia", dept: "boutique", cat: "Abiti", name: "Abito Verde Salvia", price: 89, img: "1710839422734-de9f105bfce0", sizes: SIZES, desc: "Colore delicato e caduta morbida, perfetto per cerimonie di giorno." },
  { id: "completo-beige", dept: "boutique", cat: "Abiti", name: "Completo Beige", price: 139, img: "1764179690182-79465d8d4161", tag: "Più amato", sizes: SIZES, desc: "Abito e soprabito coordinati nei toni neutri: eleganza senza sforzo." },
  { id: "maglione-nocciola", dept: "boutique", cat: "Maglieria", name: "Maglione Tricot Nocciola", price: 69, img: "1773747310662-e7cc9e681226", tag: "Novità", sizes: SIZES, desc: "Lavorazione a trecce e filato morbido sulla pelle." },
  { id: "pullover-panna", dept: "boutique", cat: "Maglieria", name: "Pullover Panna", price: 65, img: "1588271968087-4c51abe05afc", tag: "Più amato", sizes: SIZES, desc: "Il maglione avvolgente da indossare tutto l'inverno." },
  { id: "borsa-cuoio", dept: "boutique", cat: "Borse", name: "Borsa a Mano Cuoio", price: 99, img: "1691480150204-66dd1eb77391", tag: "Novità", desc: "Vera pelle, capiente e strutturata. Tracolla removibile." },
  { id: "borsa-cognac", dept: "boutique", cat: "Borse", name: "Tracolla Cognac", price: 85, img: "1624687943971-e86af76d57de", desc: "Compatta e versatile, con chiusura magnetica." },
  { id: "borsa-perla", dept: "boutique", cat: "Borse", name: "Borsa Grigio Perla", price: 79, img: "1605733513597-a8f8341084e6", desc: "Fibbie dorate e linea morbida: l'accessorio che completa il look." },
  { id: "orologio-dorato", dept: "boutique", cat: "Accessori", name: "Orologio Maglia Dorata", price: 59, img: "1576053139778-7e32f2ae3cfd", tag: "Più amato", desc: "Quadrante bianco e cinturino a maglia milanese." },
  { id: "orecchini-pendenti", dept: "boutique", cat: "Accessori", name: "Orecchini Pendenti", price: 25, img: "1652443590640-d16f7feebb5a", desc: "Leggeri e luminosi, per illuminare il viso." }
];

const GIFT_AMOUNTS = [25, 50, 100, 150];

/** Restituisce un prodotto (o una gift card "gift-50") dato l'id. */
function findProduct(id) {
  if (id && id.startsWith("gift-")) {
    const amount = Number(id.split("-")[1]);
    return { id, dept: "gift", cat: "Gift card", name: `Gift Card ${amount} €`, price: amount, img: IMG.gift, gift: true, desc: "" };
  }
  return PRODUCTS.find(p => p.id === id);
}
