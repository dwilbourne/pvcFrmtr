<?php

declare(strict_types=1);

namespace pvc\frmtr\boolean;

use pvc\frmtr\FrmtrMsgBased;
use pvc\interfaces\frmtr\bool\FrmtrBooleanInterface;
use pvc\interfaces\frmtr\msg\FrmtrMsgInterface;
use pvc\interfaces\intl\LocaleInterface;
use pvc\interfaces\msg\MsgInterface;

/**
 * Class FrmtrBoolean
 *
 * @extends FrmtrMsgBased<bool>
 * Formats a boolean value into any one of several valid Formats.
 */
class FrmtrBoolean extends FrmtrMsgBased implements FrmtrBooleanInterface
{
    public function __construct(
        MsgInterface $msg,
        FrmtrMsgInterface $frmtrMsg,
        ?LocaleInterface $locale = null
    )
    {
        /**
         * The 'format' string is the msgId in the messages data store.  For example, there are msgIds such as
         * 'yes_no' and 'true_false'.  See the messages data store for an updated list of formats.
         */
        $this->setFormat('yes_no');
        parent::__construct($msg, $frmtrMsg, $locale);
    }

    /**
     * @function format
     *
     * @param bool $value
     *
     * @return string
     */
    public function format($value): string
    {
        $this->setParameters(['true_false' => ($value ? 'true' : 'false')]);
        return $this->formatValue($value);
    }
}
