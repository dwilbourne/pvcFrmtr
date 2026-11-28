<?php

namespace pvcTests\frmtr\unit_tests\resource;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use pvc\frmtr\resource\FrmtrResource;
use pvc\frmtr\resource\FrmtrResourceClosed;
use pvc\interfaces\frmtr\msg\FrmtrMsgInterface;
use pvc\interfaces\msg\MsgInterface;

#[CoversClass(FrmtrResourceClosed::class)]
#[CoversClass(FrmtrResource::class)]
class FrmtrResourceClosedTest extends TestCase
{
    protected FrmtrResourceClosed $frmtr;

    protected Msginterface&MockObject $msg;

    protected FrmtrMsgInterface&MockObject $msgFrmtr;

    /**
     * setUp
     *
     * @return void
     */
    public function setUp(): void
    {
        $this->msg = $this->createMock(MsgInterface::class);
        $this->msgFrmtr = $this->createMock(FrmtrMsgInterface::class);
        $this->frmtr = new FrmtrResourceClosed($this->msg, $this->msgFrmtr);
    }

    /**
     * testFormat
     *
     * @return void
     */
    public function testFormat(): void
    {
        $parameters = [];
        $this->msg->expects($this->once())
            ->method('setContent')
            ->with('formatter', 'closed_resource', $parameters);
        $this->msgFrmtr->expects($this->once())
            ->method('format')
            ->with($this->msg)
            ->willReturn('(closed resource)');
        /**
         * cannot mock a closed resource directly.  And due to the nature of the test,
         * we do not want to wrap the resource in an object (thereby changing its type)
         *
         * @var resource $stream
         */
        $stream = fopen('php://memory', 'r+');
        fclose($stream);
        $this->assertEquals('(closed resource)', $this->frmtr->format($stream));
    }
}
