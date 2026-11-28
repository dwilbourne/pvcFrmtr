<?php

declare(strict_types=1);

namespace pvc\frmtr\array\array_flatteners;

use pvc\interfaces\frmtr\array\ArrayFlattenerInterface;

class ArrayFlattenerImplode extends ArrayFlattenerPhp
    implements ArrayFlattenerInterface
{

    /**
     * flatten
     *
     * @param  array<string>  $array
     *
     * @return string
     */
    public function flatten(array $array): string
    {
        $this->verifyStringValues($array);
        return $this->flattenRecurse($array);
    }

    protected function flattenRecurse(array $array): string
    {
        $tmpArray = [];
        foreach ($array as $key => $val) {
            if (is_array($val)) {
                $tmpArray[$key] = $this->flattenRecurse($val);
            } else {
                $tmpArray[$key] = $val;
            }
        }
        return implode($this->elementSeparator, $tmpArray);
    }
}