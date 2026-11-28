<?php

namespace pvcTests\frmtr\unit_tests\null;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use pvc\frmtr\null\FrmtrNull;
use pvc\interfaces\frmtr\msg\FrmtrMsgInterface;
use pvc\interfaces\msg\MsgInterface;

#[CoversClass(FrmtrNull::class)]
class FrmtrNullTest extends TestCase
{
    protected FrmtrNull $frmtr;

    protected MsgInterface&MockObject $msg;
    protected FrmtrMsgInterface&MockObject $msgFrmtr;
    protected string $msgDomain = 'formatter';
    protected string $msgId = 'null';

    public function setUp(): void
    {
        $this->msg = $this->createMock(MsgInterface::class);
        $this->msgFrmtr = $this->createMock(FrmtrMsgInterface::class);
        $this->frmtr = new FrmtrNull($this->msg, $this->msgFrmtr);
    }

    /**
     * testFormat
     *
     * @return void
     */
    public function testFormat(): void
    {
        $value = null;
        $result = 'null';

        $this->msg->expects($this->once())->method('setContent')->with(
            $this->msgDomain,
            'null_translated',
            ['null' => 'null']
        );
        $this->msgFrmtr->expects($this->once())->method('format')->with(
            $this->msg
        )->willReturn($result);

        self::assertEquals($result, $this->frmtr->format($value));
    }
}
