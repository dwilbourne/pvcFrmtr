<?php

namespace pvcTests\frmtr\html;

use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use pvc\frmtr\html\FrmtrHtml;
use pvc\interfaces\frmtr\msg\FrmtrMsgInterface;
use pvc\interfaces\html\dom\DomNodeChildCollectionInterface;
use pvc\interfaces\html\dom\node_types\DomNodeInterface;
use pvc\interfaces\intl\LocaleInterface;
use pvc\interfaces\msg\MsgInterface;
use pvc\testingutils\testingTraits\IteratorTrait;

class FrmtrHtmlTest extends TestCase
{
    use IteratorTrait;

    protected LocaleInterface&MockObject $locale;
    protected FrmtrMsgInterface&MockObject $msgFrmtr;
    protected FrmtrHtml $frmtrHtml;

    public function setUp(): void
    {
        $this->locale = $this->createMock(LocaleInterface::class);
        $this->msgFrmtr = $this->createMock(FrmtrMsgInterface::class);
        $this->frmtrHtml = new FrmtrHtml($this->msgFrmtr);
        $this->frmtrHtml->setLocale($this->locale);
    }

    /**
     * testFormat
     *
     * @return void
     * @covers \pvc\frmtr\html\FrmtrHtml::format
     */
    public function testFormat(): void
    {
        $msg = $this->createMock(MsgInterface::class);
        $msgText = 'this is some test';

        $this->msgFrmtr->method('format')->with($msg)->willReturn($msgText);

        $openingTag = '<div>';
        $closingTag = '</div>';

        $childNode = $this->createMock(DomNodeInterface::class);
        $childNode->method('generateFirstVisitOutput')->willReturn($msg);
        $childNode->method('generateLastVisitOutput')->willReturn('');
        $grandChildCollection = $this->createMock(
            DomNodeChildCollectionInterface::class
        );
        $grandChildCollection->method('valid')->willReturn(false);
        $childNode->method('getChildren')->willReturn($grandChildCollection);

        $testNode = $this->createMock(DomNodeInterface::class);
        $testNode->method('generateFirstVisitOutput')->willReturn($openingTag);
        $childCollection = $this->createMock(
            DomNodeChildCollectionInterface::class
        );
        $testNode->method('getChildren')->willReturn($childCollection);
        /**
         * see pvc testing traits for the method that makes an object iterable over an array
         */
        $this->makeMockIterableOverArray($childCollection, [$childNode]);
        $testNode->method('generateLastVisitOutput')->willReturn($closingTag);

        $expectedOutput = $openingTag.$msgText.$closingTag;
        $this->assertEquals(
            $expectedOutput,
            $this->frmtrHtml->format($testNode)
        );
    }
}
