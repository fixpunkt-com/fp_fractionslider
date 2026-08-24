<?php
namespace Fixpunkt\FpFractionslider\Tests\Unit\Domain\Model;

use TYPO3\CMS\Core\Tests\UnitTestCase;
use Fixpunkt\FpFractionslider\Domain\Model\FracEffect;
/**
 * Test case.
 *
 * @author Kurt Gusbeth <k.gusbeth@fixpunkt.com>
 */
class FracEffectTest extends UnitTestCase
{
    /**
     * @var FracEffect
     */
    protected $subject = null;

    protected function setUp()
    {
        $this->subject = new FracEffect();
    }

    protected function tearDown()
    {
    }

    /**
     * @test
     */
    public function getDatapositionReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDataposition()
        );

    }

    /**
     * @test
     */
    public function setDatapositionForStringSetsDataposition(): void
    {
        $this->subject->setDataposition('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'dataposition',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDatainReturnsInitialValueForInt()
    {
    }

    /**
     * @test
     */
    public function setDatainForIntSetsDatain()
    {
    }

    /**
     * @test
     */
    public function getDataoutReturnsInitialValueForInt()
    {
    }

    /**
     * @test
     */
    public function setDataoutForIntSetsDataout()
    {
    }

    /**
     * @test
     */
    public function getDataeaseinReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDataeasein()
        );

    }

    /**
     * @test
     */
    public function setDataeaseinForStringSetsDataeasein(): void
    {
        $this->subject->setDataeasein('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'dataeasein',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDataeaseoutReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDataeaseout()
        );

    }

    /**
     * @test
     */
    public function setDataeaseoutForStringSetsDataeaseout(): void
    {
        $this->subject->setDataeaseout('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'dataeaseout',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDatadelayReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDatadelay()
        );

    }

    /**
     * @test
     */
    public function setDatadelayForStringSetsDatadelay(): void
    {
        $this->subject->setDatadelay('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'datadelay',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDatatimeReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDatatime()
        );

    }

    /**
     * @test
     */
    public function setDatatimeForStringSetsDatatime(): void
    {
        $this->subject->setDatatime('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'datatime',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDatastepReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDatastep()
        );

    }

    /**
     * @test
     */
    public function setDatastepForStringSetsDatastep(): void
    {
        $this->subject->setDatastep('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'datastep',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDataspecialReturnsInitialValueForInt()
    {
    }

    /**
     * @test
     */
    public function setDataspecialForIntSetsDataspecial()
    {
    }
}
