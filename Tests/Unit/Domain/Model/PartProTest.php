<?php
namespace Fixpunkt\FpFractionslider\Tests\Unit\Domain\Model;

use TYPO3\CMS\Core\Tests\UnitTestCase;
use Fixpunkt\FpFractionslider\Domain\Model\PartPro;
use TYPO3\CMS\Extbase\Domain\Model\FileReference;
use Fixpunkt\FpFractionslider\Domain\Model\Cssclass;
/**
 * Test case.
 *
 * @author Kurt Gusbeth <k.gusbeth@fixpunkt.com>
 */
class PartProTest extends UnitTestCase
{
    /**
     * @var \Fixpunkt\FpFractionslider\Domain\Model\PartPro
     */
    protected $subject = null;

    protected function setUp()
    {
        $this->subject = new PartPro();
    }

    protected function tearDown()
    {
    }

    /**
     * @test
     */
    public function getTitleReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getTitle()
        );

    }

    /**
     * @test
     */
    public function setTitleForStringSetsTitle(): void
    {
        $this->subject->setTitle('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'title',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getSubtitleReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getSubtitle()
        );

    }

    /**
     * @test
     */
    public function setSubtitleForStringSetsSubtitle(): void
    {
        $this->subject->setSubtitle('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'subtitle',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getLinktitleReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getLinktitle()
        );

    }

    /**
     * @test
     */
    public function setLinktitleForStringSetsLinktitle(): void
    {
        $this->subject->setLinktitle('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'linktitle',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getLinkReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getLink()
        );

    }

    /**
     * @test
     */
    public function setLinkForStringSetsLink(): void
    {
        $this->subject->setLink('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'link',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getImageReturnsInitialValueForFileReference(): void
    {
        self::assertEquals(
            null,
            $this->subject->getImage()
        );

    }

    /**
     * @test
     */
    public function setImageForFileReferenceSetsImage(): void
    {
        $fileReferenceFixture = new FileReference();
        $this->subject->setImage($fileReferenceFixture);

        self::assertAttributeEquals(
            $fileReferenceFixture,
            'image',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getCettcontentReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getCettcontent()
        );

    }

    /**
     * @test
     */
    public function setCettcontentForStringSetsCettcontent(): void
    {
        $this->subject->setCettcontent('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'cettcontent',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDatawidthReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDatawidth()
        );

    }

    /**
     * @test
     */
    public function setDatawidthForStringSetsDatawidth(): void
    {
        $this->subject->setDatawidth('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'datawidth',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDataheightReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDataheight()
        );

    }

    /**
     * @test
     */
    public function setDataheightForStringSetsDataheight(): void
    {
        $this->subject->setDataheight('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'dataheight',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDatadepthReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDatadepth()
        );

    }

    /**
     * @test
     */
    public function setDatadepthForStringSetsDatadepth(): void
    {
        $this->subject->setDatadepth('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'datadepth',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDatapositionReturnsInitialValueForInt()
    {
    }

    /**
     * @test
     */
    public function setDatapositionForIntSetsDataposition()
    {
    }

    /**
     * @test
     */
    public function getDatahorizontalReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDatahorizontal()
        );

    }

    /**
     * @test
     */
    public function setDatahorizontalForStringSetsDatahorizontal(): void
    {
        $this->subject->setDatahorizontal('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'datahorizontal',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDataverticalReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDatavertical()
        );

    }

    /**
     * @test
     */
    public function setDataverticalForStringSetsDatavertical(): void
    {
        $this->subject->setDatavertical('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'datavertical',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDatashowtransitionReturnsInitialValueForInt()
    {
    }

    /**
     * @test
     */
    public function setDatashowtransitionForIntSetsDatashowtransition()
    {
    }

    /**
     * @test
     */
    public function getDatashowoffsetReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDatashowoffset()
        );

    }

    /**
     * @test
     */
    public function setDatashowoffsetForStringSetsDatashowoffset(): void
    {
        $this->subject->setDatashowoffset('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'datashowoffset',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDatashowdurationReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDatashowduration()
        );

    }

    /**
     * @test
     */
    public function setDatashowdurationForStringSetsDatashowduration(): void
    {
        $this->subject->setDatashowduration('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'datashowduration',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDatashowdelayReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDatashowdelay()
        );

    }

    /**
     * @test
     */
    public function setDatashowdelayForStringSetsDatashowdelay(): void
    {
        $this->subject->setDatashowdelay('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'datashowdelay',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDatahidetransitionReturnsInitialValueForInt()
    {
    }

    /**
     * @test
     */
    public function setDatahidetransitionForIntSetsDatahidetransition()
    {
    }

    /**
     * @test
     */
    public function getDatahideoffsetReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDatahideoffset()
        );

    }

    /**
     * @test
     */
    public function setDatahideoffsetForStringSetsDatahideoffset(): void
    {
        $this->subject->setDatahideoffset('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'datahideoffset',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDatahidedurationReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDatahideduration()
        );

    }

    /**
     * @test
     */
    public function setDatahidedurationForStringSetsDatahideduration(): void
    {
        $this->subject->setDatahideduration('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'datahideduration',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDatahidedelayReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDatahidedelay()
        );

    }

    /**
     * @test
     */
    public function setDatahidedelayForStringSetsDatahidedelay(): void
    {
        $this->subject->setDatahidedelay('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'datahidedelay',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDatastaydurationReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDatastayduration()
        );

    }

    /**
     * @test
     */
    public function setDatastaydurationForStringSetsDatastayduration(): void
    {
        $this->subject->setDatastayduration('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'datastayduration',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getCssclassReturnsInitialValueForCssclass(): void
    {
        self::assertEquals(
            null,
            $this->subject->getCssclass()
        );

    }

    /**
     * @test
     */
    public function setCssclassForCssclassSetsCssclass(): void
    {
        $cssclassFixture = new Cssclass();
        $this->subject->setCssclass($cssclassFixture);

        self::assertAttributeEquals(
            $cssclassFixture,
            'cssclass',
            $this->subject
        );

    }
}
