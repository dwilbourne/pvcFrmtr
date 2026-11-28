<?php

namespace pvcTests\frmtr\unit_tests\array\array_flatteners;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use pvc\frmtr\array\array_flatteners\ArrayFlattenerImplode;
use pvc\frmtr\err\FrmtrException;

/**
 * Test class for ArrayFlattenerImplode.
 *
 * Verifies the functionality of the flatten method, which recursively flattens an array into a string
 * using a configurable separator.
 */
#[CoversClass(ArrayFlattenerImplode::class)]
class ArrayFlattenerImplodeTest extends TestCase
{
    private ArrayFlattenerImplode $arrayFlattener;

    protected function setUp(): void
    {
        $this->arrayFlattener = new ArrayFlattenerImplode();
        $this->arrayFlattener->setElementSeparator(','); // Default separator
    }

    /**
     * Test that flatten correctly handles an empty array.
     */
    public function testFlattenWithEmptyArray(): void
    {
        $input = [];
        $expected = '';

        $result = $this->arrayFlattener->flatten($input);
        $this->assertEquals($expected, $result);
    }

    /**
     * Test that flatten correctly processes a simple array.
     */
    public function testFlattenWithSimpleArray(): void
    {
        $input = ['value1', 'value2', 'value3'];
        $expected = 'value1,value2,value3';

        $result = $this->arrayFlattener->flatten($input);
        $this->assertEquals($expected, $result);
    }

    /**
     * Test that flatten correctly processes a nested array.
     */
    public function testFlattenWithNestedArray(): void
    {
        /** @var string[] $input */
        $input = ['value1', ['value2', 'value3'], 'value4'];
        $expected = 'value1,value2,value3,value4';

        $result = $this->arrayFlattener->flatten($input);
        $this->assertEquals($expected, $result);
    }

    /**
     * Test that flatten respects a custom separator.
     */
    public function testFlattenWithCustomSeparator(): void
    {
        $this->arrayFlattener->setElementSeparator(';');

        /** @var string[] $input */
        $input = ['value1', ['value2', 'value3'], 'value4'];
        $expected = 'value1;value2;value3;value4';

        $result = $this->arrayFlattener->flatten($input);
        $this->assertEquals($expected, $result);
    }

    /**
     * Test that flatten correctly handles an array with special characters in values.
     */
    public function testFlattenWithSpecialCharacters(): void
    {
        /** @var string[] $input */
        $input = ["value\n1", "value\t2", "value3"];
        $expected = "value\n1,value\t2,value3";

        $result = $this->arrayFlattener->flatten($input);
        $this->assertEquals($expected, $result);
    }

    /**
     * Test that flatten throws an exception when the array contains non-string values.
     */
    public function testFlattenWithNonStringValues(): void
    {
        $this->expectException(FrmtrException::class);

        $input = ['value1', 123, 'value3'];
        /** @phpstan-ignore-next-line */
        $this->arrayFlattener->flatten($input);
    }
}