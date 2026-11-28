<?php

namespace pvc\frmtr\html;

use pvc\frmtr\FrmtrAbstract;
use pvc\interfaces\frmtr\msg\FrmtrMsgInterface;
use pvc\interfaces\html\element\ElementInterface;
use pvc\interfaces\intl\LocaleInterface;
use pvc\interfaces\msg\MsgInterface;

/**
 * @extends FrmtrAbstract<ElementInterface>
 */
class FrmtrHtmlElement extends FrmtrAbstract
{
    public function __construct(
        protected FrmtrMsgInterface $msgFrmtr,
        ?LocaleInterface $locale = null,
    ) {
        parent::__construct($locale);
    }

    /**
     * format
     *
     * @param  ElementInterface  $value
     *
     * @return string
     */
    public function format($value): string
    {
        $output = $value->generateFirstVisitOutput();
        if ($output instanceof MsgInterface) {
            $output = $this->msgFrmtr->format($output);
        }
        //foreach ($value->getChildren() as $child) {
        //    $output .= $this->format($child);
        //}
        $output .= $value->generateLastVisitOutput();
        return $output;
    }
}