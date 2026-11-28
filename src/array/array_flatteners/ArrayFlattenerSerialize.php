<?php

declare(strict_types=1);

namespace pvc\frmtr\array\array_flatteners;


use pvc\interfaces\frmtr\array\ArrayFlattenerInterface;

class ArrayFlattenerSerialize extends ArrayFlattenerAbstract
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
        return serialize($array);
    }

}