<?php

declare(strict_types=1);

$EM_CONF[$_EXTKEY] = [
    'title' => 'T3Starter Customizer',
    'description' => 'Optional theme customizer for the T3Starter site mastertheme.',
    'category' => 'templates',
    'state' => 'stable',
    'version' => '1.0.0',
    'author' => 'T3STARTER',
    'author_email' => 'info@t3starter.de',
    'author_company' => 'Team T3Starter',
    'constraints' => [
        'depends' => [
            'typo3' => '13.4.0-14.99.99',
            'site_mastertheme' => '1.0.0-1.1.1',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
];
