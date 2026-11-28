<?php

namespace pvc\frmtr\unknown;

use pvc\frmtr\FrmtrAbstract;
use pvc\interfaces\frmtr\msg\FrmtrMsgInterface;
use pvc\interfaces\frmtr\resource\FrmtrResourceInterface;
use pvc\interfaces\intl\LocaleInterface;
use pvc\interfaces\msg\MsgInterface;

/**
 * there is no data type for an unknown type so you can't fill in the
 * generic
 *
 * @phpstan-ignore-next-line
 */
class FrmtrUnknown extends FrmtrAbstract implements FrmtrResourceInterface
{
    public function __construct(
        /**
         * @var MsgInterface
         * outputting something for an unknown type should be done in a language neutral way, use the Msg library.
         */
        protected MsgInterface $msg,
        protected FrmtrMsgInterface $msgFrmtr,
        protected string $format = 'unknown_type',
        ?LocaleInterface $locale = null,
    ) {
        parent::__construct($locale);
    }

    public function format($value): string
    {
        $domain = 'formatter';
        $msgId = $this->format;
        $parameters = [];
        $this->msg->setContent($domain, $msgId, $parameters);
        return $this->msgFrmtr->format($this->msg);
    }
}