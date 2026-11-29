<?php
/**
 * PRO upsell content, generated from the plogins.com registry by
 * scripts/gen-pro-upsell.mjs. The admin upsell renders this; curate the
 * feature list to fit this plugin's settings screen (do not invent features).
 *
 * @package respondo-pro
 */

defined('ABSPATH') || exit;

return [
    'name'       => 'Respondo Pro',
    'url'        => 'https://plogins.com/respondo-pro/pricing/',
    'sellable'   => true,
    'price_from' => 29,
    'currency'   => 'EUR',
    'lead'       => [
        'en' => 'FAQ search, helpful voting, categories and AI FAQ drafting are available in the 0.4.0 release.',
        'pl' => 'Wyszukiwarka FAQ, głosowanie, kategorie i szkicowanie AI są dostępne w wydaniu 0.4.0.',
    ],
    'features'   => [
        [
            'en' => ['title' => 'FAQ search', 'desc' => 'A search box that filters questions and answers on the product page as the shopper types.'],
            'pl' => ['title' => 'Wyszukiwarka FAQ', 'desc' => 'Pole wyszukiwania filtrujące pytania i odpowiedzi na karcie produktu.'],
        ],
        [
            'en' => ['title' => 'Helpful voting', 'desc' => '"Was this helpful?" voting without comments; counts stored per product.'],
            'pl' => ['title' => 'Ocena przydatności', 'desc' => 'Klienci odpowiadają na pytanie "Was this helpful?" bez komentarzy; głosy są zapisywane osobno dla każdego produktu.'],
        ],
        [
            'en' => ['title' => 'FAQ categories', 'desc' => 'Group questions into categories on the product page.'],
            'pl' => ['title' => 'Kategorie FAQ', 'desc' => 'Grupuj pytania w kategorie na karcie produktu.'],
        ],
        [
            'en' => ['title' => 'AI FAQ drafting', 'desc' => 'Generate draft questions and answers from product context in wp-admin.'],
            'pl' => ['title' => 'Szkice FAQ z pomocą AI', 'desc' => 'Generuj szkice pytań i odpowiedzi z danych produktu w panelu.'],
        ],
    ],
];
