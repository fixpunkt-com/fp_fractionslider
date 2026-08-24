<?php
// Einbindung Flexform + Plugin
foreach (['fractionslider', 'sliderpro', 'sliderrevolution', 'list', 'show'] as $plugin) {
    $pluginSignature = 'fpfractionslider_' . $plugin;
    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::registerPlugin(
        'FpFractionslider',
        ucfirst($plugin),
        'LLL:EXT:fp_fractionslider/Resources/Private/Language/locallang_be.xlf:tx_fp_fractionslider_domain_model_' . $plugin,
        'ext-fpfractionslider-wizard-icon',
        'plugins',
        'LLL:EXT:fp_fractionslider/Resources/Private/Language/locallang_be.xlf:tx_fp_fractionslider_domain_model.description'
    );
    \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addToAllTCAtypes(
        'tt_content',
        '--div--;Configuration,pi_flexform,',
        $pluginSignature,
        'after:subheader');
    \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPiFlexFormValue(
        '*',
        'FILE:EXT:fp_fractionslider/Configuration/FlexForms/flexform_' . $plugin . '.xml',
        $pluginSignature
    );
}
