<?php

namespace MtHaml\Tests;

use MtHaml\Indentation\Undefined;

class IndentationTest extends \PHPUnit\Framework\TestCase
{
    #[\PHPUnit\Framework\Attributes\DataProvider('getTransitionData')]
    public function testTransition($expectChar, $expectWidth, $expectLevel, $expectString, array $transitions)
    {
        $i = new Undefined();
        foreach ($transitions as $transition) {
            $i = $i->newLevel($transition);
        }
        $this->assertSame($expectChar, $i->getChar());
        $this->assertSame($expectWidth, $i->getWidth());
        $this->assertSame($expectLevel, $i->getLevel());
        $this->assertSame($expectString, $i->getString());
    }

    public static function getTransitionData()
    {
        return [
            'none' => [
                'expectChar' => null,
                'expectWidth' => null,
                'expectLevel' => 0,
                'expectString' => '',
                "transitions" => [''],
            ],
            'one' => [
                'expectChar' => ' ',
                'expectWidth' => 2,
                'expectLevel' => 1,
                'expectString' => '  ',
                "transitions" => ['  '],
            ],
            'two' => [
                'expectChar' => ' ',
                'expectWidth' => 2,
                'expectLevel' => 2,
                'expectString' => '    ',
                "transitions" => ['  ', '    '],
            ],
            'two, 3 spaces' => [
                'expectChar' => ' ',
                'expectWidth' => 3,
                'expectLevel' => 2,
                'expectString' => '      ',
                "transitions" => ['   ', '      '],
            ],
            'two, 4 spaces' => [
                'expectChar' => ' ',
                'expectWidth' => 4,
                'expectLevel' => 2,
                'expectString' => '        ',
                "transitions" => ['    ', '        '],
            ],
            'two, tabs' => [
                'expectChar' => "\t",
                'expectWidth' => 1,
                'expectLevel' => 2,
                'expectString' => "\t\t",
                "transitions" => ["\t", "\t\t"],
            ],
            'same level' => [
                'expectChar' => ' ',
                'expectWidth' => 2,
                'expectLevel' => 2,
                'expectString' => '    ',
                "transitions" => ['  ', '    ', '    '],
            ],
            'undent' => [
                'expectChar' => ' ',
                'expectWidth' => 2,
                'expectLevel' => 1,
                'expectString' => '  ',
                "transitions" => ['  ', '    ', '  '],
            ],
            'undent many' => [
                'expectChar' => ' ',
                'expectWidth' => 2,
                'expectLevel' => 1,
                'expectString' => '  ',
                "transitions" => ['  ', '    ', '      ', '  '],
            ],
            'undent to zero' => [
                'expectChar' => ' ',
                'expectWidth' => 2,
                'expectLevel' => 0,
                'expectString' => '',
                "transitions" => ['  ', '    ', '      ', ''],
            ],
        ];
    }

    public function testOnlySpacesAndTabsAreAllowed()
    {
        $this->expectException(\MtHaml\Indentation\IndentationException::class);
        $this->expectExceptionMessageMatches('/' . preg_quote('Indentation can use only tabs or spaces', '/') . '/');
        $i = new Undefined();
        $i->newLevel("_");
    }

    public function testCanNotMixTabsAndSpaces()
    {
        $this->expectException(\MtHaml\Indentation\IndentationException::class);
        $this->expectExceptionMessageMatches('/' . preg_quote('Indentation can\'t use both tabs and spaces', '/') . '/');
        $i = new Undefined();
        $i->newLevel(" \t");
    }

    public function testCanOnlyIndentOneLevelAtOnce()
    {
        $this->expectException(\MtHaml\Indentation\IndentationException::class);
        $this->expectExceptionMessageMatches('/' . preg_quote('The line was indented more than one level deeper than the previous line', '/') . '/');
        $i = new Undefined();
        $i = $i->newLevel(" ");
        $i = $i->newLevel("    ");
    }

    public function testWidthMustBeConsistent()
    {
        $this->expectException(\MtHaml\Indentation\IndentationException::class);
        $this->expectExceptionMessageMatches('/' . preg_quote('Inconsistent indentation: 3 is not a multiple of 2', '/') . '/');
        $i = new Undefined();
        $i = $i->newLevel("  ");
        $i = $i->newLevel("   ");
    }
}

