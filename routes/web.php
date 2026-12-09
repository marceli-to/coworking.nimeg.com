<?php

use Illuminate\Support\Facades\Route;
use Statamic\Facades\Entry;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('sitemap.xml', function () {
  $entries = Entry::query()
    ->where('collection', 'pages')
    ->where('published', true)
    ->get()
    ->filter(fn ($entry) => $entry->url());

  $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
  $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

  foreach ($entries as $entry) {
    $xml .= "  <url>\n";
    $xml .= '    <loc>' . e($entry->absoluteUrl()) . "</loc>\n";
    $xml .= '    <lastmod>' . $entry->lastModified()->toDateString() . "</lastmod>\n";
    $xml .= "  </url>\n";
  }

  $xml .= '</urlset>' . "\n";

  return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
});
