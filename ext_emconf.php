<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'Soho - opening hours',
    'description' => 'Opening hours: normal hours, special openings, closures and holidays, with today\'s status and reopening date.',
    'category' => 'plugin',
    'author' => 'Giulia Tuveri, Alessandro Tuveri',
    'author_email' => 'gt@specialistaweb.it',
    'author_company' => 'Specialistaweb',
    'state' => 'stable',
    'version' => '13.4.0',
    'constraints' => [
        'depends' => [
            'php' => '8.2.0-8.5.99',
            'typo3' => '13.4.0-14.4.99',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
    'autoload' => [
        'psr-4' => [
            'Specialistaweb\\Soho\\' => 'Classes',
        ],
    ],
];
