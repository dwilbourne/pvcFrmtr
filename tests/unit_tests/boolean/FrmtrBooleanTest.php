<?php
/**
 * @author: Doug Wilbourne (dougwilbourne@gmail.com)
 */

declare(strict_types=1);

namespace pvcTests\frmtr\unit_tests\boolean;

use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use pvc\frmtr\boolean\FrmtrBoolean;
use pvc\frmtr\FrmtrAbstract;
use pvc\interfaces\frmtr\msg\FrmtrMsgInterface;
use pvc\interfaces\msg\MsgInterface;

#[CoversClass(FrmtrBoolean::class)]
#[CoversClass(FrmtrAbstract::class)]
class FrmtrBooleanTest extends TestCase
{
    protected MockObject $msg;

    protected MockObject $msgFormatter;

    protected FrmtrBoolean $boolFormatter;

    protected string $msgDomain = 'formatter';

    public function setUp() : void
    {
        $this->msg = $this->createMock(MsgInterface::class);
        $this->msgFormatter = $this->createMock(FrmtrMsgInterface::class);
        $this->boolFormatter = new FrmtrBoolean($this->msg, $this->msgFormatter);
    }

    /**
     * testConstruct
     */
    #[AllowMockObjectsWithoutExpectations]
    public function testConstruct(): void
    {
        self::assertInstanceOf(FrmtrBoolean::class, $this->boolFormatter);
    }

    /**
     * testSetGetFormat
     */
    public function testSetGetFormat() : void
    {
        $msgId = $format = 'yes_no';
        $value = true;
        $result = 'yes';
        $this->boolFormatter->setFormat($format);
        $this->msg->expects($this->once())->method('setContent')->with(
            $this->msgDomain,
            $msgId,
            ['true_false' => $value]
        );
        $this->msgFormatter->expects($this->once())->method('format')->with(
            $this->msg
        )->willReturn($result);
        self::assertEquals($result, $this->boolFormatter->format($value));
    }

    /**
     * testFormat
     */
    public function testFormat() : void
    {
        $value = true;
        $format = 'yes';

        $parameters = ['true_false' => 'true'];
        $this->msg->expects($this->once())->method('setContent')->with(
            'formatter',
            $format,
            $parameters
        );
        $this->boolFormatter->setFormat($format);

        $this->msgFormatter->expects($this->once())->method('format')->with($this->msg);
        $this->boolFormatter->format($value);
    }
}
