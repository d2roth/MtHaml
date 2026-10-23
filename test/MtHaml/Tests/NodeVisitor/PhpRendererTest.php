<?php

namespace MtHaml\Tests\NodeVisitor;

use MtHaml\NodeVisitor\PhpRenderer;
use MtHaml\Environment;
use MtHaml\Node\InterpolatedString;
use MtHaml\Node\Text;

class PhpRendererTest extends \PHPUnit\Framework\TestCase
{
    #[\PHPUnit\Framework\Attributes\DataProvider('getTestTrimInlineCommentsData')]
    public function testTrimInlineComments($expect, $code)
    {
        $env = new Environment('php');
        $renderer = new PhpRenderer($env);
        $result = $renderer->trimInlineComments($code);
        $this->assertSame($expect, $result);
    }

    public static function getTestTrimInlineCommentsData()
    {
        return [
            'no comments' => ['1 + 2', '1 + 2'],
            '# comment' => ['1 + 2', '1 + 2 # comment'],
            '// comment' => ['1 + 2', '1 + 2 // comment'],
            'comment without whitespace' => ['1 + 2', '1 + 2// comment'],

            'double quoted string' => [
                '"foo"', '"foo" # bar'
            ],
            'double quoted string with escapes' => [
                '"f\\\\o\\"o\n"', '"f\\\\o\\"o\n" # bar'
            ],
            'single quoted string' => [
                '\'foo\'', '\'foo\' # bar'
            ],
            'single quoted string with escapes' => [
                '\'f\\\\o\\\'o\'', '\'f\\\\o\\\'o\' # bar'
            ],
            'backticks string' => [
                '`foo`', '`foo` # bar'
            ],
            'backticks string with escapes' => [
                '`f\\\\o\\`o`', '`f\\\\o\\`o` # bar'
            ],
            'double quoted string with #' => [
                '"fo#o"', '"fo#o" # bar'
            ],
            '# in comment' => [
                '"foo"', '"foo" # b # a # r'
            ],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('getPhpOpenTagsAreEscapedData')]
    public function testPhpOpenTagsAreEscaped($expect, $node)
    {
        $env = $this->createStub(\MtHaml\Environment::class);

        $r = new PhpRenderer($env);

        $node = $node();
        $node->accept($r);

        $output = $r->getOutput();
        $this->assertSame($expect, $output);
    }

    public static function getPhpOpenTagsAreEscapedData()
    {
        $pos = [0, 0];

        return [
            'middle' => [
                'expect' => "foo <?php echo '<?'; ?> bar",
                'node' => fn() => new Text($pos, "foo <? bar"),
            ],
            '? leading in node, not preceeded by <' => [
                'expect' => "foo ? bar",
                'node' => fn() => new InterpolatedString($pos, [
                    new Text($pos, 'foo '),
                    new Text($pos, '? bar'),
                ]),
            ],
            '? leading in node, preceeded by <' => [
                'expect' => "foo <<?php echo '?'; ?> bar",
                'node' => fn() => new InterpolatedString($pos, [
                    new Text($pos, 'foo <'),
                    new Text($pos, '? bar'),
                ]),
            ],
            '? leading in node, globally leading' => [
                'expect' => "<?php echo '?'; ?> bar",
                'node' => fn() => new InterpolatedString($pos, [
                    new Text($pos, '? bar'),
                ]),
            ],
        ];
    }
}
