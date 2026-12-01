<?php
/** robots.txt dinamico (raggiungibile come /robots.txt) */
require __DIR__ . '/app/bootstrap.php';
header('Content-Type: text/plain; charset=utf-8');
echo "User-agent: *\n";
echo "Disallow: /staff/\n";
echo "Disallow: /api/\n";
echo "Disallow: /ordina\n";
echo "Disallow: /install.php\n\n";
echo 'Sitemap: ' . abs_url('/sitemap.xml') . "\n";
