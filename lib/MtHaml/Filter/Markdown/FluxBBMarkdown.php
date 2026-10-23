<?php

namespace MtHaml\Filter\Markdown;

use FluxBB\CommonMark\DocumentParser;
use FluxBB\CommonMark\Renderer;
use MtHaml\Filter\Markdown;

class FluxBBMarkdown extends Markdown
{
    public function __construct(private readonly DocumentParser $parser, private readonly Renderer $renderer, $forceOptimization = false)
    {
        parent::__construct($forceOptimization);
    }

    public function filter($content, array $context, $options)
    {
        return $this->renderer->render($this->parser->convert($content));
    }
}
