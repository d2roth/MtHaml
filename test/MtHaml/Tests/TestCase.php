<?php

namespace MtHaml\Tests;

class TestCase extends \PHPUnit\Framework\TestCase
{
    protected $detect_user_warnings = false;
    protected $thrown_user_warnings = [];

    public function assertException($parts, ?\Exception $e = null)
    {
        if (empty($parts['EXCEPTION'])) {
            if (null !== $e) {
                throw $e;
            }

            return;
        }

        [$class, $message] = explode("\n", $parts['EXCEPTION'], 2);

        if (!empty($class)) {
            if (null === $e) {
                $this->assertThat(
                    NULL,
                    new \PHPUnit\Framework\Constraint\Exception($class)
                );
            }
            if (($e !== null ? $e::class : self::class) !== $class) {
                throw $e;
            }
        }
        if (!empty($message)) {
            $re = addcslashes($message, '~');
            $re = "~^($re)$~";
            $this->assertMatchesRegularExpression($re, $e->getMessage());
        }
    }

    public function assertUserWarning($parts){
        $warnings = $this->getUserWarnings();
        $this->assertNotEmpty($warnings);
        $this->assertSame($parts['E_USER_WARNING'], $warnings[0]);
    }

    public function parseTestFile($file)
    {
        $contents = file_get_contents($file);
        $splits = preg_split('#^--([^-]*)--$#m', $contents, -1, PREG_SPLIT_DELIM_CAPTURE);
        $parts = [];

        while (false !== $key = next($splits)) {
            $parts[$key] = substr(next($splits), 1, -1);
        }

        return $parts;
    }

    public function expectUserWarning(){
        if( $this->detect_user_warnings ) {
            throw new Exception(__METHOD__ . " can only be called once per test");
        }

        $this->detect_user_warnings = true;

        $self = &$this;

        set_error_handler(
            static function (int $severity, string $message) use (&$self): bool {
                if ($severity !== E_USER_WARNING) {
                    return false;
                }

                $self->thrown_user_warnings[] = $message;

                return true;
            }
        );
    }

    public function getUserWarnings(){
        if (!$this->detect_user_warnings){
            throw new \Exception("\$this->expectUserWarning() must be called before getting the warnings.");
        }

        return $this->thrown_user_warnings;
    }

    protected function tearDown(): void{
        if( $this->detect_user_warnings ){
            restore_error_handler();
        }
    }
}
