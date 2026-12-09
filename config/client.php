<?php

$baseUrl = rtrim(env('APP_URL', 'https://coworking.nimeg.com'), '/');

return [
  'base_url' => $baseUrl,
  'meta_title' => 'Coworking Baden-Dättwil – Arbeitsplätze mit Aussicht | nimeg CO',
  'meta_description' => 'Moderne Coworking-Arbeitsplätze im Täfernquartier Baden-Dättwil: Dachterrasse, Meetingraum, Lounge und Küche, 3 Minuten zur A1. Jetzt Besichtigung vereinbaren.',

  // JSON-LD (schema.org) for the homepage. Add openingHoursSpecification and
  // priceRange once the client has sent opening hours and prices.
  'schema' => [
    '@context' => 'https://schema.org',
    '@type' => 'LocalBusiness',
    '@id' => $baseUrl . '/#business',
    'name' => 'nimeg CO Coworking',
    'legalName' => 'nimeg CO gmbh',
    'description' => 'Coworking-Arbeitsplätze und Arbeitsbereiche im Attikageschoss mit Dachterrasse im Täfernquartier, Baden-Dättwil.',
    'keywords' => 'Coworking, Coworking Space, Arbeitsplatz mieten, Meetingraum, Baden, Dättwil',
    'url' => $baseUrl . '/',
    'logo' => $baseUrl . '/web-app-manifest-512x512.png',
    'image' => [
      $baseUrl . '/opengraph.jpg',
      $baseUrl . '/assets/nimeg-coworking-spaces-daettwil-header1.jpg',
      $baseUrl . '/assets/nimeg-coworking-spaces-daettwil-header3.jpg',
      $baseUrl . '/assets/nimeg-coworking-spaces-daettwil-projekt2.jpg',
    ],
    'telephone' => '+41 62 873 50 25',
    'email' => 'co@nimeg.com',
    'address' => [
      '@type' => 'PostalAddress',
      'streetAddress' => 'Täfernstrasse 14a',
      'postalCode' => '5405',
      'addressLocality' => 'Baden-Dättwil',
      'addressRegion' => 'AG',
      'addressCountry' => 'CH',
    ],
    'geo' => [
      '@type' => 'GeoCoordinates',
      'latitude' => 47.448016,
      'longitude' => 8.292851,
    ],
    'hasMap' => 'https://maps.app.goo.gl/EtX3eDTKU456GShG7',
    'amenityFeature' => array_map(fn ($name) => [
      '@type' => 'LocationFeatureSpecification',
      'name' => $name,
      'value' => true,
    ], [
      'Dachterrasse',
      'Meetingraum',
      'Lounge',
      'Küche',
      'Internet',
      'Drucker und Scanner',
      'Schliessfächer',
      'Tiefgaragenstellplatz',
    ]),
    'parentOrganization' => [
      '@type' => 'Organization',
      'name' => 'nimeg',
      'url' => 'https://nimeg.com',
    ],
  ],
];
