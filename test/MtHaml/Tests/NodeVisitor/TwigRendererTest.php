<?php

namespace MtHaml\Tests\NodeVisitor;

use MtHaml\Node\Text;
use MtHaml\NodeVisitor\TwigRenderer;
use MtHaml\Node\InterpolatedString;

class TwigRendererTest extends \PHPUnit\Framework\TestCase
{
    #[\PHPUnit\Framework\Attributes\DataProvider('getCurlyPercentAndCurlyCurclyAreEscapedData')]
    public function testCurlyPercentAndCurlyCurclyAreEscaped($expect, $node)
    {
        $env = $this->createStub(\MtHaml\Environment::class);

        $r = new TwigRenderer($env);

        $node = $node();
        $node->accept($r);

        $output = $r->getOutput();
        $this->assertSame($expect, $output);
    }

    public static function getCurlyPercentAndCurlyCurclyAreEscapedData()
    {
        $pos = [0, 0];

        return [
            'middle' => [
                'expect' => "foo {{ '{{' }} bar {{ '{%' }} baz",
                'node' => fn() => new Text($pos, "foo {{ bar {% baz"),
            ],
            'leading in node, not preceeded by {' => [
                'expect' => "foo % bar { baz",
                'node' => fn() => new InterpolatedString($pos, [
                    new Text($pos, 'foo '),
                    new Text($pos, '% bar '),
                    new Text($pos, '{ baz'),
                ]),
            ],
            'leading in node, preceeded by {' => [
                'expect' => "foo {{{ '%' }} bar {{{ '{' }} baz",
                'node' => fn() => new InterpolatedString($pos, [
                    new Text($pos, 'foo {'),
                    new Text($pos, '% bar {'),
                    new Text($pos, '{ baz'),
                ]),
            ],
            'leading in node, globally leading' => [
                'expect' => "{{ '%' }} bar",
                'node' => fn() => new InterpolatedString($pos, [
                    new Text($pos, '% bar'),
                ]),
            ],
        ];
    }
}
