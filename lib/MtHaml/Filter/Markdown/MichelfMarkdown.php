<?php

namespace MtHaml\Filter\Markdown;

use MtHaml\Filter\Markdown;

class MichelfMarkdown extends Markdown
{
    public function __construct(private readonly \Michelf\Markdown $markdown, $forceOptimization = false)
    {
        parent::__construct($forceOptimization);
    }

    public function filter($content, array $context, $options)
    {
        return $this->markdown->transform($content);
    }
}
