<?php

namespace pvc\frmtr\object;

use pvc\frmtr\FrmtrAbstract;
use pvc\interfaces\frmtr\FrmtrInterface;

/**
 * @extends FrmtrAbstract<object>
 */
class FrmtrObject extends FrmtrAbstract implements FrmtrInterface
{

    public function format($value): string
    {
        assert(is_object($value));
        return serialize($value);
    }
}