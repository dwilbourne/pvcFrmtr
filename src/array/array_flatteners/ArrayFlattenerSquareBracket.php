<?php

declare(strict_types=1);

namespace pvc\frmtr\array\array_flatteners;

use pvc\interfaces\frmtr\array\ArrayFlattenerInterface;

class ArrayFlattenerSquareBracket extends ArrayFlattenerPhp
    implements ArrayFlattenerInterface
{

    /**
     * @var array<string>
     */
    protected array $resultArray = [];

    /**
     * format
     *
     * @param  array<string>  $array
     *
     * @return string
     */
    public function flatten(array $array): string
    {
        $topLevelPrefix = '';
        $this->verifyStringValues($array);

        foreach ($array as $key => $val) {
            $this->formatKeyValue($key, $val, $topLevelPrefix);
        }
        return implode($this->elementSeparator, $this->resultArray);
    }

    /**
     * formatKeyValue
     *
     * @param  array-key  $key
     * @param  string|array<mixed>  $value
     * @param  string  $prefix
     *
     * @return void
     *
     * this recursive routine is run after all the values in the original array have been
     * formatted, e.g. converted to strings.  Therefore, the $value argument
     * to the function can be strictly typed as being either a string or an array
     */
    protected function formatKeyValue(
        int|string $key,
        string|array $value,
        string $prefix
    ): void {
        /**
         * if prefix is empty, do not wrap the key in brackets
         */
        $prefix .= $prefix ? '['.$key.']' : $key;
        if (is_array($value)) {
            foreach ($value as $subKey => $subValue) {
                /** @var string|array<mixed> $subValue */
                $this->formatKeyValue($subKey, $subValue, $prefix);
            }
        } else {
            $this->resultArray[] = $prefix.'='.$value;
        }
    }
}