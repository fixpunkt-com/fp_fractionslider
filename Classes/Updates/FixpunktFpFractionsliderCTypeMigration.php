<?php

declare(strict_types=1);

namespace Fixpunkt\FpFractionslider\Updates;

use TYPO3\CMS\Install\Attribute\UpgradeWizard;
use TYPO3\CMS\Install\Updates\AbstractListTypeToCTypeUpdate;

#[UpgradeWizard('fixpunktFpFractionsliderCTypeMigration')]
final class FixpunktFpFractionsliderCTypeMigration extends AbstractListTypeToCTypeUpdate
{
    public function getTitle(): string
    {
        return 'Migrate "Fixpunkt FpFractionslider" plugins to content elements.';
    }

    public function getDescription(): string
    {
        return 'The "Fixpunkt FpFractionslider" plugins are now registered as content element. Update migrates existing records and backend user permissions.';
    }

    /**
     * This must return an array containing the "list_type" to "CType" mapping
     *
     *  Example:
     *
     *  [
     *      'pi_plugin1' => 'pi_plugin1',
     *      'pi_plugin2' => 'new_content_element',
     *  ]
     *
     * @return array<string, string>
     */
    protected function getListTypeToCTypeMapping(): array
    {
        return [
            'fpfractionslider_fractionslider' => 'fpfractionslider_fractionslider',
            'fpfractionslider_sliderpro' => 'fpfractionslider_sliderpro',
            'fpfractionslider_sliderrevolution' => 'fpfractionslider_sliderrevolution',
            'fpfractionslider_list' => 'fpfractionslider_list',
            'fpfractionslider_show' => 'fpfractionslider_show'
        ];
    }
}
