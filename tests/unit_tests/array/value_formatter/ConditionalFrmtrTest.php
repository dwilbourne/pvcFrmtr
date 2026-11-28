<?php

declare(strict_types=1);

namespace pvcTests\frmtr\unit_tests\array\value_formatter;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use pvc\frmtr\array\value_formatter\ConditionalFrmtr;
use pvc\interfaces\frmtr\FrmtrInterface;
use pvc\interfaces\intl\LocaleInterface;
use pvc\interfaces\validator\ValTesterInterface;

#[CoversClass(ConditionalFrmtr::class)]
class ConditionalFrmtrTest extends TestCase
{
    public function testSetLocaleSetsLocaleOnFormatter(): void
    {
        // Arrange
        $mockLocale = $this->createStub(LocaleInterface::class);
        $mockValTester = $this->createStub(ValTesterInterface::class);
        $mockFrmtr = $this->createMock(FrmtrInterface::class);

        $mockFrmtr->expects($this->once())
            ->method('setLocale')
            ->with($mockLocale);

        $conditionalFrmtr = new ConditionalFrmtr($mockValTester, $mockFrmtr);

        // Act
        $conditionalFrmtr->setLocale($mockLocale);

        // Assert
        // Assertion is already handled by the expects() method above.
    }


    public function testFormatReturnsFormattedValueWhenValid(): void
    {
        // Arrange
        $value = 'testValue';
        $expectedOutput = 'formattedValue';

        $mockValTester = $this->createMock(ValTesterInterface::class);
        $mockFrmtr = $this->createMock(FrmtrInterface::class);

        $mockValTester->expects($this->once())
            ->method('testValue')
            ->with($value)
            ->willReturn(true);

        $mockFrmtr->expects($this->once())
            ->method('format')
            ->with($value)
            ->willReturn($expectedOutput);

        $conditionalFrmtr = new ConditionalFrmtr($mockValTester, $mockFrmtr);

        // Act
        $result = $conditionalFrmtr->format($value);

        // Assert
        $this->assertSame($expectedOutput, $result);
    }

    public function testFormatReturnsEmptyStringWhenInvalid(): void
    {
        // Arrange
        $value = 'testValue';

        $mockValTester = $this->createMock(ValTesterInterface::class);
        $mockFrmtr = $this->createMock(FrmtrInterface::class);

        $mockValTester->expects($this->once())
            ->method('testValue')
            ->with($value)
            ->willReturn(false);

        $mockFrmtr->expects($this->never())
            ->method('format');

        $conditionalFrmtr = new ConditionalFrmtr($mockValTester, $mockFrmtr);

        // Act
        $result = $conditionalFrmtr->format($value);

        // Assert
        $this->assertSame('', $result);
    }
}

