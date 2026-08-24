<?php
declare(strict_types=1);

use TYPO3\CMS\Core\Information\Typo3Version;
use Fixpunkt\FpFractionslider\Controller\SlideController;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

defined('TYPO3') || die('Access denied.');

call_user_func(
    function()
	{
        ExtensionUtility::configurePlugin(
            'FpFractionslider',
            'Fractionslider',
            [   SlideController::class => 'fractionslider'     ],
            [   SlideController::class => ''    ],
            \TYPO3\CMS\Extbase\Utility\ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
        );
        ExtensionUtility::configurePlugin(
            'FpFractionslider',
            'Sliderpro',
            [   SlideController::class => 'sliderpro'     ],
            [   SlideController::class => ''    ],
            \TYPO3\CMS\Extbase\Utility\ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
        );
        ExtensionUtility::configurePlugin(
            'FpFractionslider',
            'Sliderrevolution',
            [   SlideController::class => 'sliderrevolution'     ],
            [   SlideController::class => ''    ],
            \TYPO3\CMS\Extbase\Utility\ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
        );
        ExtensionUtility::configurePlugin(
            'FpFractionslider',
            'List',
            [   SlideController::class => 'list'     ],
            [   SlideController::class => ''    ],
            \TYPO3\CMS\Extbase\Utility\ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
        );
        ExtensionUtility::configurePlugin(
            'FpFractionslider',
            'Show',
            [   SlideController::class => 'show'     ],
            [   SlideController::class => ''    ],
            \TYPO3\CMS\Extbase\Utility\ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
        );
    }
);


