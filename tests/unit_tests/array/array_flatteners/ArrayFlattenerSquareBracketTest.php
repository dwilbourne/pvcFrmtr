<?php

namespace pvcTests\frmtr\unit_tests\array\array_flatteners;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use pvc\frmtr\array\array_flatteners\ArrayFlattenerSquareBracket;
use pvc\frmtr\err\FrmtrException;

/**
 * Test class for ArrayFlattenerSquareBracket.
 *
 * Verifies the functionality of the flatten method, which flattens an array
 * using square-bracket notation for nested structures.
 */
#[CoversClass(ArrayFlattenerSquareBracket::class)]
class ArrayFlattenerSquareBracketTest extends TestCase
{
    private ArrayFlattenerSquareBracket $arrayFlattener;

    protected function setUp(): void
    {
        $this->arrayFlattener = new ArrayFlattenerSquareBracket();
        $this->arrayFlattener->setElementSeparator('&');
    }

    /**
     * Test that flatten correctly flattens a simple associative array.
     */
    public function testFlattenWithSimpleArray(): void
    {
        $input = ['key1' => 'value1', 'key2' => 'value2'];
        $expected = 'key1=value1&key2=value2';

        $result = $this->arrayFlattener->flatten($input);
        $this->assertEquals($expected, $result);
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
     * Test that flatten correctly handles a nested associative array.
     */
    public function testFlattenWithNestedArray(): void
    {
        /** @var string[] $input */
        $input = ['key1' => ['subkey1' => 'subvalue1'], 'key2' => 'value2'];
        $expected = 'key1[subkey1]=subvalue1&key2=value2';

        $result = $this->arrayFlattener->flatten($input);
        $this->assertEquals($expected, $result);
    }

    /**
     * Test that flatten correctly handles a deeply nested array.
     */
    public function testFlattenWithDeeplyNestedArray(): void
    {
        /** @var string[] $input */
        $input = [
            'key1' => ['subkey1' => ['subsubkey1' => 'subsubvalue1']],
            'key2' => 'value2'
        ];
        $expected = 'key1[subkey1][subsubkey1]=subsubvalue1&key2=value2';

        $result = $this->arrayFlattener->flatten($input);
        $this->assertEquals($expected, $result);
    }

    /**
     * Test that flatten correctly handles an array with numeric keys.
     */
    public function testFlattenWithNumericKeys(): void
    {
        /** @var string[] $input */
        $input = [
            'key1' => 'value1',
            0      => 'value2',
            1      => ['subkey' => 'subvalue']
        ];
        $expected = 'key1=value1&0=value2&1[subkey]=subvalue';

        $result = $this->arrayFlattener->flatten($input);
        $this->assertEquals($expected, $result);
    }

    /**
     * Test that flatten correctly handles special characters in keys and values.
     */
    public function testFlattenWithSpecialCharacters(): void
    {
        $this->arrayFlattener->setElementSeparator('&');
        $input = ['key1' => 'value1\n', 'key[2]' => 'val=ue2'];
        $expected = 'key1=value1\n&key[2]=val=ue2';

        $result = $this->arrayFlattener->flatten($input);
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
        $this->arrayFlattener->flatten($input);
    }

    /**
     * Test that flatten throws an exception when a nested array contains non-string values.
     */
    public function testFlattenWithNestedNonStringValues(): void
    {
        $this->expectException(FrmtrException::class);

        $input = ['key1' => ['subkey' => 123]];
        /** @phpstan-ignore-next-line */
        $this->arrayFlattener->flatten($input);
    }

}