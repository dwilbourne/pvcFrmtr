<?php

/**
 * @author: Doug Wilbourne (dougwilbourne@gmail.com)
 */

declare(strict_types=1);

namespace pvcTests\frmtr\msg;

use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;
use pvc\frmtr\msg\FrmtrMsg;
use pvc\interfaces\intl\LocaleInterface;
use pvc\interfaces\msg\DomainCatalogInterface;
use pvc\interfaces\msg\MsgInterface;


#[CoversClass(FrmtrMsg::class)]
class FrmtrMsgTest extends TestCase
{
    protected LocaleInterface&MockObject $locale;

    protected DomainCatalogInterface&MockObject $catalog;

    protected FrmtrMsg $frmtr;

    public function setUp(): void
    {
        $this->locale = $this->createMock(LocaleInterface::class);
        $this->catalog = $this->createMock(DomainCatalogInterface::class);
        $this->frmtr = new FrmtrMsg($this->catalog);
        $this->frmtr->setLocale($this->locale);
    }

    #[AllowMockObjectsWithoutExpectations]
    public function testSetGetLocale(): void
    {
        $newLocale = $this->createStub(LocaleInterface::class);
        $this->frmtr->setLocale($newLocale);
        self::assertEquals($newLocale, $this->frmtr->getLocale());
    }

    #[AllowMockObjectsWithoutExpectations]
    public function testFormat(): void
    {
        $domain = 'domain';
        $msgId = 'msgId';
        $msgText = 'some string';
        $parameters = [1 => 'fiver'];

        $msg = $this->createStub(MsgInterface::class);
        $msg->method('contentIsSet')->willReturn(true);
        $msg->method('getMsgId')->willReturn($msgId);
        $msg->method('getDomain')->willReturn($domain);

        $this->catalog->method('getMessage')->with($msgId)->willReturn($msgText);
        $this->catalog->method('getLocale')->willReturn((string)$this->locale);

        $expectedResult = $msgText;

        $msg->method('getParameters')->willReturn($parameters);
        $actualResult = $this->frmtr->format($msg);

        self::assertEquals($expectedResult, $actualResult);
    }

    #[AllowMockObjectsWithoutExpectations]
    public function testFormatThrowsExceptionIfMessageNotFoundInCatalog(): void
    {
        $msg = $this->createStub(MsgInterface::class);
        $msg->method('getMsgId')->willReturn('bad.id');
        $msg->method('getDomain')->willReturn('domain');

        $this->catalog->method('getMessage')->with('bad.id')->willReturn(null);

        $this->expectException(\pvc\frmtr\err\FrmtrException::class);
        $this->frmtr->format($msg);
    }

    #[AllowMockObjectsWithoutExpectations]
    public function testFormatReturnsEmptyStringOnFailure(): void
    {
        $msg = $this->createStub(MsgInterface::class);
        $msg->method('getMsgId')->willReturn('msgId');
        $msg->method('getDomain')->willReturn('domain');
        $msg->method('getParameters')->willReturn(['foo' => 'bar']);

        // A pattern that will fail formatting because it expects an array index but we might give it something else?
        // Actually, MessageFormatter::create returns null if the pattern is invalid.
        $this->catalog->method('getMessage')->willReturn(
            '{'
        ); // Invalid pattern

        $result = $this->frmtr->format($msg);
        $this->assertEquals('', $result);
    }
}
