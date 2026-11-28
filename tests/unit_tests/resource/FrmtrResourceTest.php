<?php

namespace pvcTests\frmtr\unit_tests\resource;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use pvc\frmtr\resource\FrmtrResource;
use pvc\interfaces\frmtr\msg\FrmtrMsgInterface;
use pvc\interfaces\msg\MsgInterface;

#[CoversClass(FrmtrResource::class)]
class FrmtrResourceTest extends TestCase
{
    protected FrmtrResource $frmtr;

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
        $this->frmtr = new FrmtrResource($this->msg, $this->msgFrmtr);
    }

    /**
     * testFormat
     *
     * @return void
     */
    public function testFormat(): void
    {
        $parameters = ['resource' => 'stream'];
        $this->msg->expects($this->once())
            ->method('setContent')
            ->with('formatter', 'resource', $parameters);
        $this->msgFrmtr->expects($this->once())
            ->method('format')
            ->with($this->msg)
            ->willReturn('stream');
        /**
         * cannot mock a resource directly.  And due to the nature of the test,
         * we do not want to wrap the resource in an object (thereby changing its type)
         *
         * @var resource $stream
         */
        $stream = fopen('php://memory', 'r+');
        $this->assertEquals('stream', $this->frmtr->format($stream));
        fclose($stream);
    }
}
