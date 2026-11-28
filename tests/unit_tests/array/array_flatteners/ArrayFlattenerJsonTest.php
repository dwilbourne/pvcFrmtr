<?php

namespace pvcTests\frmtr\unit_tests\array\array_flatteners;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use pvc\frmtr\array\array_flatteners\ArrayFlattenerJson;
use pvc\frmtr\err\FrmtrException;

/**
 * Class ArrayFrmtrJsonTest
 *
 * Unit tests for the flatten method in the ArrayFrmtrJson class.
 */
#[CoversClass(ArrayFlattenerJson::class)]
class ArrayFlattenerJsonTest extends TestCase
{
    private ArrayFlattenerJson $arrayFrmtrJson;

    protected function setUp(): void
    {
        $this->arrayFrmtrJson = new ArrayFlattenerJson();
    }

    /**
     * Test that flatten correctly encodes a simple associative array.
     */
    public function testFlattenWithSimpleArray(): void
    {
        $input = ['key1' => 'value1', 'key2' => 'value2'];
        $expected = '{"key1":"value1","key2":"value2"}';

        $result = $this->arrayFrmtrJson->flatten($input);
        $this->assertEquals($expected, $result);
    }

    /**
     * Test that flatten handles an empty array correctly.
     */
    public function testFlattenWithEmptyArray(): void
    {
        $input = [];
        $expected = '[]';

        $result = $this->arrayFrmtrJson->flatten($input);
        $this->assertEquals($expected, $result);
    }

    /**
     * Test that flatten handles a nested array.
     */
    public function testFlattenWithNestedArray(): void
    {
        /** @var string[] $input */
        $input = ['key1' => ['subkey1' => 'subvalue1'], 'key2' => 'value2'];
        $expected = '{"key1":{"subkey1":"subvalue1"},"key2":"value2"}';

        $result = $this->arrayFrmtrJson->flatten($input);
        $this->assertEquals($expected, $result);
    }

    /**
     * Test that flatten handles special characters in the array values.
     */
    public function testFlattenWithSpecialCharacters(): void
    {
        $input = ['key1' => "value1\n", 'key2' => "value2\t"];
        $expected = '{"key1":"value1\n","key2":"value2\t"}';

        $result = $this->arrayFrmtrJson->flatten($input);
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
        $this->arrayFrmtrJson->flatten($input);
    }
}