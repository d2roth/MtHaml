<?php

namespace MtHaml\Tests;

use Exception;

require_once __DIR__ . '/TestCase.php';

class EnvironmentTest extends TestCase
{

    #[\PHPUnit\Framework\Attributes\DataProvider('getEnvironmentTests')]
    public function testEnvironment($file)
    {
        $parts = $this->parseTestFile($file);

        file_put_contents($file . '.haml', $parts['HAML']);
        file_put_contents($file . '.php', $parts['FILE']);
        file_put_contents($file . '.exp', $parts['EXPECT']);

        if (isset($parts['SKIPIF'])) {
            file_put_contents($file . '.skip.php', $parts['SKIPIF']);
        }

        if (isset($parts['SKIPIF'])) {
            ob_start();
            require $file . '.skip.php';
            $out = ob_get_clean();
            if (str_contains($out, 'skip')) {
                return $this->markTestSkipped();
            }
        }

        if (isset($parts['E_USER_WARNING'])) {
            $this->expectUserWarning();
        }

        $obLevel = ob_get_level();
        try {
            ob_start();
            require $file . '.php';
            $out = ob_get_clean();
        } catch (\Exception $e) {
            $this->assertException($parts, $e);
            $this->cleanup($file);

            return;
        } finally {
            // A fixture can skip the test between ob_start() and ob_get_clean()
            while (ob_get_level() > $obLevel) {
                ob_end_clean();
            }
        }

        if( isset($parts['E_USER_WARNING']) ) {
            $this->assertUserWarning($parts);
        }
        if( isset($parts['EXCEPTION']) ){
            $this->assertException($parts);
        }

        file_put_contents($file . '.out', $out);

        $this->assertSame($parts['EXPECT'], $out);

        $this->cleanup($file);
    }

    protected function cleanup($file)
    {
        if (file_exists($file . '.out')) {
            unlink($file . '.out');
        }
        unlink($file . '.haml');
        unlink($file . '.php');
        unlink($file . '.exp');
    }

    public static function getEnvironmentTests()
    {
        if (false !== $tests = getenv('ENV_TESTS')) {
            $files = explode(' ', $tests);
        } else {
            $files = glob(__DIR__ . '/fixtures/environment/*.test');
        }

        return array_map(fn($file) => [$file], array_combine($files, $files));
    }
}
