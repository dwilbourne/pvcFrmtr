<?php

namespace pvc\frmtr\resource;

use pvc\frmtr\FrmtrAbstract;
use pvc\frmtr\FrmtrMsgBased;
use pvc\interfaces\frmtr\msg\FrmtrMsgInterface;
use pvc\interfaces\frmtr\resource\FrmtrResourceInterface;
use pvc\interfaces\intl\LocaleInterface;
use pvc\interfaces\msg\MsgInterface;

/**
 * @extends FrmtrMsgBased<resource>
 */
class FrmtrResource extends FrmtrMsgBased implements FrmtrResourceInterface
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
        $this->setFormat('resource');
        parent::__construct($msg, $msgFrmtr, $locale);
    }

    /**
     * format
     *
     * @param  resource  $value
     *
     * @return string
     */
    public function format($value): string
    {
        $this->setParameters(['resource' => get_resource_type($value)]);
        return $this->formatValue($value);
    }
}
