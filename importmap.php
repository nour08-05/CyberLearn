<?php

/**
 * Importmap de CyberLearn.
 * Les bibliothèques front sont copiées dans assets/lib/ (aucun CDN externe :
 * fonctionne hors ligne et reste compatible avec la Content-Security-Policy).
 */
return [
    'app' => [
        'path' => './assets/app.js',
        'entrypoint' => true,
    ],
    'admin' => [
        'path' => './assets/admin.js',
        'entrypoint' => true,
    ],
    '@symfony/stimulus-bundle' => [
        'path' => './vendor/symfony/stimulus-bundle/assets/dist/loader.js',
    ],
    '@hotwired/stimulus' => [
        'path' => './assets/lib/stimulus/stimulus.js',
    ],
    '@hotwired/turbo' => [
        'path' => './assets/lib/turbo/turbo.es2017-esm.js',
    ],
    'chart.js' => [
        'path' => './assets/lib/chartjs/chart.js',
    ],
    'canvas-confetti' => [
        'path' => './assets/lib/confetti/confetti.js',
    ],
];
