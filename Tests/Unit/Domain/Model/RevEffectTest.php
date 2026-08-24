<?php
namespace Fixpunkt\FpFractionslider\Tests\Unit\Domain\Model;

use TYPO3\CMS\Core\Tests\UnitTestCase;
use Fixpunkt\FpFractionslider\Domain\Model\RevEffect;
/**
 * Test case.
 *
 * @author Kurt Gusbeth <k.gusbeth@fixpunkt.com>
 */
class RevEffectTest extends UnitTestCase
{
    /**
     * @var RevEffect
     */
    protected $subject = null;

    protected function setUp()
    {
        $this->subject = new RevEffect();
    }

    protected function tearDown()
    {
    }

    /**
     * @test
     */
    public function getDataxReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDatax()
        );

    }

    /**
     * @test
     */
    public function setDataxForStringSetsDatax(): void
    {
        $this->subject->setDatax('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'datax',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDatayReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDatay()
        );

    }

    /**
     * @test
     */
    public function setDatayForStringSetsDatay(): void
    {
        $this->subject->setDatay('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'datay',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDatastartReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDatastart()
        );

    }

    /**
     * @test
     */
    public function setDatastartForStringSetsDatastart(): void
    {
        $this->subject->setDatastart('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'datastart',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDatawhitespaceReturnsInitialValueForInt()
    {
    }

    /**
     * @test
     */
    public function setDatawhitespaceForIntSetsDatawhitespace()
    {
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
    public function getDatahoffsetReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDatahoffset()
        );

    }

    /**
     * @test
     */
    public function setDatahoffsetForStringSetsDatahoffset(): void
    {
        $this->subject->setDatahoffset('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'datahoffset',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDatavoffsetReturnsInitialValueForString(): void
    {
        self::assertSame(
            '',
            $this->subject->getDatavoffset()
        );

    }

    /**
     * @test
     */
    public function setDatavoffsetForStringSetsDatavoffset(): void
    {
        $this->subject->setDatavoffset('Conceived at T3CON10');

        self::assertAttributeEquals(
            'Conceived at T3CON10',
            'datavoffset',
            $this->subject
        );

    }

    /**
     * @test
     */
    public function getDataresponsiveoffsetReturnsInitialValueForInt()
    {
    }

    /**
     * @test
     */
    public function setDataresponsiveoffsetForIntSetsDataresponsiveoffset()
    {
    }

    /**
     * @test
     */
    public function getDatabasealignReturnsInitialValueForInt()
    {
    }

    /**
     * @test
     */
    public function setDatabasealignForIntSetsDatabasealign()
    {
    }
}
