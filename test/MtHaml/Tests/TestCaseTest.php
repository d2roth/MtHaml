<?php

namespace MtHaml\Tests;

require_once __DIR__ . '/TestCase.php';

class TestCaseTest extends TestCase
{
    public function testAssertExceptionReturnsIfNothingExceptedAndThrown()
    {
        $this->assertNull($this->assertException([], null));
    }

    public function testAssertExceptionThrowsIfNothingExpectedButThrown()
    {
        $this->expectException(\LogicException::class);
        $e = new \LogicException;
        $this->assertException([], $e);
    }

    public function testAssertExceptionFailsIfExpectedButNothingThrown()
    {
        $this->expectException(\PHPUnit\Framework\ExpectationFailedException::class);
        $this->expectExceptionMessageMatches('/' . preg_quote('Failed asserting that exception of type "Foo"', '/') . '/');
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
        $this->expectException(\PHPUnit\Framework\ExpectationFailedException::class);
        $this->expectExceptionMessageMatches('/' . preg_quote('Failed asserting that \'foo\' matches PCRE pattern "~^(bar)$~".', '/') . '/');
        $e = new \Exception('foo');
        $this->assertException(['EXCEPTION' => "Exception\nbar"], $e);
    }

    public function testUserWarningIsCaught()
    {
        $this->expectUserWarning();

        $message = 'User Level Error';
        trigger_error($message, E_USER_WARNING);

        $warnings = $this->getUserWarnings();
        $this->assertNotEmpty($warnings);
        $this->assertSame($warnings, [$message]);
    }

    public function testUserErrorsAreNotCaughtAsWarnings()
    {
        $this->expectUserWarning();
        trigger_error("E_USER_ERROR", E_USER_NOTICE);
        $this->assertEmpty($this->getUserWarnings());
    }

    public function testUserWarningTriggersErrorIfNotExpected()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessageMatches('/' . preg_quote("\$this->expectUserWarning() must be called before getting the warnings.", '/') . '/');
        @trigger_error("User Level Error", E_USER_WARNING);
        $this->assertEmpty($this->getUserWarnings());
    }
}
