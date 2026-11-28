<?php

/**
 * @author: Doug Wilbourne (dougwilbourne@gmail.com)
 */
declare (strict_types=1);

namespace pvcTests\frmtr\unit_tests\text;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use pvc\frmtr\text\FrmtrText;

#[CoversClass(FrmtrText::class)]
class FrmtrTextTest extends TestCase
{
    protected FrmtrText $formatter;

    public function setUp(): void
    {
        $this->formatter = new FrmtrText();
    }

    /**
     * testFormat
     */
    public function testFormat(): void
    {
        $testValue = 'some string';
        self::assertEquals($testValue, $this->formatter->format($testValue));
    }
}
