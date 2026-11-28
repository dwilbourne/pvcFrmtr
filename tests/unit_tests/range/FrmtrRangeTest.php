<?php

/**
 * @template DataType
 */
declare (strict_types=1);

namespace pvcTests\frmtr\unit_tests\range;

use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use pvc\frmtr\range\FrmtrRange;
use pvc\interfaces\frmtr\FrmtrGenericInterface;
use pvc\interfaces\html\attribute\DataType;
use pvc\interfaces\struct\range\RangeInterface;

#[CoversClass(FrmtrRange::class)]
class FrmtrRangeTest extends TestCase
{
    protected FrmtrRange $formatter;

    /** @var MockObject&FrmtrGenericInterface<DataType> */
    protected MockObject&FrmtrGenericInterface $rangeElementFormatter;

    public function setUp(): void
    {
        $this->rangeElementFormatter = $this->createMock(
            FrmtrGenericInterface::class
        );
        $this->formatter = new FrmtrRange($this->rangeElementFormatter);
    }

    /**
     * testConstruct
     */
    #[AllowMockObjectsWithoutExpectations]
    public function testConstruct(): void
    {
        self::assertInstanceOf(FrmtrRange::class, $this->formatter);
    }

    /**
     * testSetGetRangeElementFormatter
     */
    #[AllowMockObjectsWithoutExpectations]
    public function testSetGetRangeElementFormatter(): void
    {
        $newElementFormatter = $this->createStub(FrmtrGenericInterface::class);
        $this->formatter->setRangeElementFrmtr($newElementFormatter);
        self::assertEquals($newElementFormatter, $this->formatter->getRangeElementFrmtr());
    }

    /**
     * testFormatWithDifferentMinMax
     */
    public function testFormatWithDifferentMinMax(): void
    {
        $min = 3;
        $max = 5;
        $mockRange = $this->createMock(RangeInterface::class);
        $mockRange->expects($this->once())->method('getRange')->willReturn([$min, $max]);
        $callBack = (fn(int $x): string => (string)$x);
        $this->rangeElementFormatter->expects($this->exactly(2))->method('format')->willReturnCallback($callBack);
        $expectedResult = '3-5';
        self::assertEquals($expectedResult, $this->formatter->format($mockRange));
    }

    /**
     * testFormatWithIdenticalMinMax
     */
    public function testFormatWithIdenticalMinMax(): void
    {
        $min = 3;
        $max = 3;
        $mockRange = $this->createMock(RangeInterface::class);
        $mockRange->expects($this->once())->method('getRange')->willReturn([$min, $max]);
        $callBack = (fn(int $x): string => (string)$x);
        $this->rangeElementFormatter->expects($this->once())->method('format')->willReturnCallback($callBack);
        $expectedResult = '3';
        self::assertEquals($expectedResult, $this->formatter->format($mockRange));
    }
}
