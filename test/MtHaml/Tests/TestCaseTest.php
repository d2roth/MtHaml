<?php

namespace MtHaml\Tests;

require_once __DIR__ . '/TestCase.php';

class TestCaseTest extends TestCase
{
    public function testAssertExceptionReturnsIfNothingExceptedAndThrown()
    {
        $this->assertException([], null);
    }

    public function testAssertExceptionThrowsIfNothingExpectedButThrown()
    {
        $this->expectException(\LogicException::class);
        $e = new \LogicException;
        $this->assertException([], $e);
    }

    public function testAssertExceptionFailsIfExpectedButNothingThrown()
    {
        $this->expectException('PHPUnit_Framework_ExpectationFailedException');
        $this->expectExceptionMessageIsOrContains('Failed asserting that exception of type "Foo"');
        $this->assertException(['EXCEPTION' => "Foo\n"], null);
    }

    public function testAssertExceptionThrowsIfWrongExceptionClass()
    {
        $this->expectException(\LogicException::class);
        $e = new \LogicException;
        $this->assertException(['EXCEPTION' => "Foo\n"], $e);
    }

    public function testAssertExceptionFailsIfMessageDoesNotMatch()
    {
        $this->expectException('PHPUnit_Framework_ExpectationFailedException');
        $this->expectExceptionMessageIsOrContains('Failed asserting that \'foo\' matches PCRE pattern "~^(bar)$~".');
        $e = new \Exception('foo');
        $this->assertException(['EXCEPTION' => "Exception\nbar"], $e);
    }
}
