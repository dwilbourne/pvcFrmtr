<?php
/**
 * @author: Doug Wilbourne (dougwilbourne@gmail.com)
 */

declare(strict_types=1);

namespace pvcTests\frmtr\unit_tests\numeric;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use pvc\frmtr\numeric\FrmtrInteger;
use pvc\interfaces\intl\LocaleInterface;

#[CoversClass(FrmtrInteger::class)]
class FrmtrIntegerTest extends TestCase
{
    protected FrmtrInteger $frmtr;

    public function setUp(): void
    {
        $this->frmtr = new FrmtrInteger();

        $locale = $this->createStub(LocaleInterface::class);
        $locale->method('__toString')->willReturn('en');
        $this->frmtr->setLocale($locale);
    }

    /**
     * @function testFormat
     * @param int $value
     * @param string $expectedValue
     */
    #[DataProvider('numberProvider')]
    public function testFormat(int $value, string $expectedValue) : void
    {
        self::assertEquals($expectedValue, $this->frmtr->format($value));
    }

    /**
     * numberProvider
     *
     * @return array<string, list<int|string>>
     */
    public static function numberProvider(): array
    {
        return [
            'basic test' => [5, '5'],
            'includes grouping separator' => [1234, '1,234'],
            'negative number' => [-12345, '-12,345']
        ];
    }
}
