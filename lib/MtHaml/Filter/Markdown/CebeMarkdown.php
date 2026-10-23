<?php

namespace MtHaml\Filter\Markdown;

use cebe\markdown\Parser;
use MtHaml\Filter\Markdown;

class CebeMarkdown extends Markdown
{
    public function __construct(private readonly Parser $markdown, $forceOptimization = false)
    {
        parent::__construct($forceOptimization);
    }

    public function filter($content, array $context, $options)
    {
        return $this->markdown->parse($content);
    }
}
