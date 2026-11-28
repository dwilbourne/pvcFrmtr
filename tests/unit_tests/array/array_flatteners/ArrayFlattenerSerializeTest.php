<?php

namespace pvcTests\frmtr\unit_tests\array\array_flatteners;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use pvc\frmtr\array\array_flatteners\ArrayFlattenerSerialize;
use pvc\frmtr\err\FrmtrException;

/**
 * Test class for ArrayFrmtrSerialize.
 *
 * Verifies the functionality of the flatten method, which serializes an array into a string.
 */
#[CoversClass(ArrayFlattenerSerialize::class)]
class ArrayFlattenerSerializeTest extends TestCase
{
    private ArrayFlattenerSerialize $arrayFrmtrSerialize;

    protected function setUp(): void
    {
        $this->arrayFrmtrSerialize = new ArrayFlattenerSerialize();
    }

    /**
     * Test that flatten correctly serializes a simple associative array.
     */
    public function testFlattenWithSimpleArray(): void
    {
        $input = ['key1' => 'value1', 'key2' => 'value2'];
        $expected = 'a:2:{s:4:"key1";s:6:"value1";s:4:"key2";s:6:"value2";}';

        $result = $this->arrayFrmtrSerialize->flatten($input);
        $this->assertEquals($expected, $result);
    }

    /**
     * Test that flatten correctly serializes an empty array.
     */
    public function testFlattenWithEmptyArray(): void
    {
        $input = [];
        $expected = 'a:0:{}';

        $result = $this->arrayFrmtrSerialize->flatten($input);
        $this->assertEquals($expected, $result);
    }

    /**
     * Test that flatten correctly serializes a nested array.
     */
    public function testFlattenWithNestedArray(): void
    {
        /** @var string[] $input */
        $input = ['key1' => ['subkey1' => 'subvalue1'], 'key2' => 'value2'];
        $expected
            = 'a:2:{s:4:"key1";a:1:{s:7:"subkey1";s:9:"subvalue1";}s:4:"key2";s:6:"value2";}';

        $result = $this->arrayFrmtrSerialize->flatten($input);
        $this->assertEquals($expected, $result);
    }

    /**
     * Test that flatten correctly serializes an array with special characters in values.
     */
    public function testFlattenWithSpecialCharacters(): void
    {
        $input = ['key1' => 'value1\n', 'key2' => 'value2\t'];
        $expected
            = 'a:2:{s:4:"key1";s:8:"value1\n";s:4:"key2";s:8:"value2\t";}';

        $result = $this->arrayFrmtrSerialize->flatten($input);
        $this->assertEquals($expected, $result);
    }

    /**
     * Test that flatten throws an exception when the array contains non-string values.
     */
    public function testFlattenWithNonStringValues(): void
    {
        $this->expectException(FrmtrException::class);

        $input = ['key1' => 'value1', 'key2' => 123];
        /** @phpstan-ignore-next-line */
        $this->arrayFrmtrSerialize->flatten($input);
    }
}