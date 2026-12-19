<?php

declare(strict_types=1);

defined('TYPO3') or die('Access denied.');

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

ExtensionManagementUtility::addStaticFile(
    't3starter_customizer',
    'Configuration/Sets/T3starterCustomizer',
    'LLL:EXT:t3starter_customizer/Resources/Private/Language/locallang.xlf:staticTemplate.customizer'
);