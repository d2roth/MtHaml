<?php

namespace MtHaml\Tests\Node;

use MtHaml\Node\Doctype;

class DoctypeTest extends \MtHaml\Tests\TestCase
{
    #[\PHPUnit\Framework\Attributes\DataProvider('getGetDoctypeReturnsDefaultOneWhenInvalidData')]
    public function testGetDoctypeReturnsDefaultOneWhenInvalid($format, $doctype)
    {
        $node = new Doctype(['lineno' => 0, 'column' => 0], 'invalid', null);

        $result = @$node->getDoctype($format);
        $this->assertSame($doctype, $result);
    }

    public static function getGetDoctypeReturnsDefaultOneWhenInvalidData()
    {
        return [
            ['html5', '<!DOCTYPE html>'],
            ['xhtml', '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">'],
        ];
    }

    // public function expectUserWarning(string $message, callable $callback){
    //     $warnings = [];
    //     set_error_handler(
    //         static function (int $severity, string $message) use (&$warnings): bool {
    //             if ($severity !== E_USER_WARNING) {
    //                 return false;
    //             }

    //             $warnings[] = $message;

    //             return true;
    //         }
    //     );

    //     try {
    //         $callback();
    //     } finally {
    //         restore_error_handler();
    //     }

    //     $this->assertNotEmpty($warnings);
    //     $this->assertSame($message, $warnings[0]);
    // }

    #[\PHPUnit\Framework\Attributes\DataProvider('getGetDoctypeTriggersWarningWhenInvalidData')]
    public function testGetDoctypeTriggersWarningWhenInvalid($format, $msg)
    {
        $this->expectUserWarning();
        $node = new Doctype(['lineno' => 0, 'column' => 0], 'invalid', null);
        
        $e = null;
        
        $node->getDoctype($format);
        
        $warnings = $this->getUserWarnings();
        $this->assertContains($msg, $warnings);
    }

    public static function getGetDoctypeTriggersWarningWhenInvalidData()
    {
        return [
            ['html5', "No such doctype '!!! invalid' for the format 'html5'. Available doctypes for the current format are: '!!!', '!!! 5'"],
            ['xhtml', "No such doctype '!!! invalid' for the format 'xhtml'. Available doctypes for the current format are: '!!!', '!!! strict', '!!! frameset', '!!! 5', '!!! 1.1', '!!! basic', '!!! mobile', '!!! rdfa'"],
        ];
    }
}
