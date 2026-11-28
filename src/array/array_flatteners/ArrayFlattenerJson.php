<?php

declare(strict_types=1);

namespace pvc\frmtr\array\array_flatteners;

use pvc\interfaces\frmtr\array\ArrayFlattenerInterface;

class ArrayFlattenerJson extends ArrayFlattenerAbstract
    implements ArrayFlattenerInterface
{

    /**
     * format
     *
     * @param  array<string>  $array
     *
     * @return string
     */
    public function flatten(array $array): string
    {
        $this->verifyStringValues($array);
        /**
         * if json_encode fails it returns null
         */
        return json_encode($array) ?: '';
    }
}