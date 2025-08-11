<?php

namespace pvc\frmtr\html;

use pvc\frmtr\Frmtr;
use pvc\interfaces\frmtr\msg\FrmtrMsgInterface;
use pvc\interfaces\html\dom\node_types\DomNodeInterface;
use pvc\interfaces\msg\MsgInterface;

/**
 * @extends Frmtr<DomNodeInterface>
 */
class FrmtrHtml extends Frmtr
{
    public function __construct(protected FrmtrMsgInterface $msgFrmtr)
    {
    }

    /**
     * format
     *
     * @param  DomNodeInterface  $value
     *
     * @return string
     */
    public function format($value): string
    {
        $output = $value->generateFirstVisitOutput();
        if ($output instanceof MsgInterface) {
            $output = $this->msgFrmtr->format($output);
        }
        foreach ($value->getChildren() as $child) {
            $output .= $this->format($child);
        }
        $output .= $value->generateLastVisitOutput();
        return $output;
    }
}