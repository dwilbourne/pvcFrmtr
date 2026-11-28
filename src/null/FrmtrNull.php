<?php

namespace pvc\frmtr\null;

use pvc\frmtr\FrmtrMsgBased;
use pvc\interfaces\frmtr\msg\FrmtrMsgInterface;
use pvc\interfaces\frmtr\null\FrmtrNullInterface;
use pvc\interfaces\intl\LocaleInterface;
use pvc\interfaces\msg\MsgInterface;

/**
 * @extends FrmtrMsgBased<null>
 */
class FrmtrNull extends FrmtrMsgBased implements FrmtrNullInterface
{
    /**
     *
     * @param  MsgInterface  $msg
     * @param  FrmtrMsgInterface  $msgFrmtr
     * @param ?LocaleInterface  $locale
     *
     */
    public function __construct(

        /**
         * outputting a word for null should be done in a language neutral way, so we use the Msg
         * library.
         */
        MsgInterface $msg,
        FrmtrMsgInterface $msgFrmtr,
        ?LocaleInterface $locale = null,
    ) {
        /**
         * other valid formats include 'null_empty' and 'null_zero'.  See the
         * messages data store for an updated list.
         */
        $this->setFormat('null_translated');
        parent::__construct($msg, $msgFrmtr, $locale);
    }

    /**
     * @function format
     *
     * @param  null  $value
     *
     * @return string
     */
    public function format($value): string
    {
        $this->setParameters(['null' => 'null']);
        return $this->formatValue($value);
    }

}