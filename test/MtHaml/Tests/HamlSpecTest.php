<?php

namespace MtHaml\Tests;

use MtHaml\Environment;
use MtHaml\Support\Twig\Extension;

class HamlSpecTest extends \PHPUnit\Framework\TestCase
{
    #[\PHPUnit\Framework\Attributes\DataProvider('getTestData')]
    public function testSpec($name, $test)
    {
        if (!getenv('HAML_SPEC_TEST_JSON_PATH')) {
            $this->markTestSkipped('HAML_SPEC_TEST_JSON_PATH not set');
        }

        $config = [
            'enable_escaper' => false,
        ];

        if (isset($test['config'])) {
            foreach ($test['config'] as $key => $value) {
                switch ($key) {
                case 'format':
                    $config['format'] = $value;
                    break;
                default:
                }
            }
        }

        $locals = [];

        if (isset($test['locals'])) {
            $locals = $test['locals'];
        }

        $env = new Environment('twig', $config);
        $str = $env->compileString($test['haml'], "$name.haml");

        $loader = new \Twig\Loader\ArrayLoader([
            'test.twig' => $str,
        ]);
        $twig = new \Twig\Environment($loader);
        $twig->addExtension(new Extension);

        $html = $twig->render('test.twig', $locals);

        $expect = $test['html'];

        $this->assertSame($expect, rtrim($html));
    }

    public static function getTestData()
    {
        $inputPath = getenv('HAML_SPEC_TEST_JSON_PATH');
        if (!$inputPath) {
            return [[null, null]];
        }

        $input = json_decode(file_get_contents($inputPath), true);

        return self::genData($input);
    }

    private static function genData($input, $prefix = '')
    {
        $data = [];

        foreach ($input as $key => $value) {
            if (!isset($value['haml'])) {
                $data = array_merge($data, self::genData($value, $prefix.$key.': '));
            } else {
                $name = $prefix.$key.': ';
                $data[$name] = [$name, $value];
            }
        }

        return $data;
    }
}
