<?php

/**
 * @author: Doug Wilbourne (dougwilbourne@gmail.com)
 */

declare(strict_types=1);

namespace pvc\frmtr\text;

use pvc\frmtr\FrmtrAbstract;

/**
 * Class FrmtrText
 *
 * @extends FrmtrAbstract<string>
 */
class FrmtrText extends FrmtrAbstract
{
    /**
     * format
     * @param string $value
     * @return string
     */
    public function format($value): string
    {
        return $value;
    }
}
