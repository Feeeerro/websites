<?php
/** Sitemap XML generata automaticamente (raggiungibile come /sitemap.xml) */
require __DIR__ . '/app/bootstrap.php';
header('Content-Type: application/xml; charset=utf-8');
$pages = [
    '/' => ['1.0', 'weekly', 'index.php'],
    '/menu' => ['0.9', 'weekly', 'app/menu.php'],
    '/prenota' => ['0.9', 'monthly', 'prenota.php'],
    '/chi-siamo' => ['0.7', 'monthly', 'chi-siamo.php'],
    '/eventi' => ['0.7', 'weekly', 'app/content.php'],
    '/galleria' => ['0.6', 'monthly', 'galleria.php'],
    '/contatti' => ['0.8', 'monthly', 'contatti.php'],
    '/faq' => ['0.6', 'monthly', 'app/content.php'],
    '/lavora-con-noi' => ['0.4', 'monthly', 'lavora-con-noi.php'],
    '/privacy' => ['0.2', 'yearly', 'privacy.php'],
    '/cookie' => ['0.2', 'yearly', 'cookie.php'],
];
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($pages as $path => [$prio, $freq, $file]) {
    $mod = date('Y-m-d', @filemtime(__DIR__ . '/' . $file) ?: time());
    echo "  <url><loc>" . e(abs_url($path)) . "</loc><lastmod>$mod</lastmod><changefreq>$freq</changefreq><priority>$prio</priority></url>\n";
}
echo '</urlset>';
