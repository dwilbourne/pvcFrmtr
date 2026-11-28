<?php

namespace pvc\frmtr\resource;

use pvc\frmtr\FrmtrAbstract;
use pvc\frmtr\FrmtrMsgBased;
use pvc\interfaces\frmtr\msg\FrmtrMsgInterface;
use pvc\interfaces\frmtr\resource\FrmtrResourceInterface;
use pvc\interfaces\intl\LocaleInterface;
use pvc\interfaces\msg\MsgInterface;

/**
 * there is no data type for a closed resource so you can't fill in the
 * generic
 *
 * @phpstan-ignore-next-line
 */
class FrmtrResourceClosed extends FrmtrMsgBased
    implements FrmtrResourceInterface
{
    public function __construct(
        /**
         * @var MsgInterface
         * outputting something for a resource should be done in a language neutral way, use the Msg library.
         */
        MsgInterface $msg,
        FrmtrMsgInterface $msgFrmtr,
        ?LocaleInterface $locale = null,
    ) {
        $this->setFormat('closed_resource');
        parent::__construct($msg, $msgFrmtr, $locale);
    }

    public function format($value): string
    {
        return $this->formatValue($value);
    }
}