<?php

namespace MtHaml\Filter;

use Gregwar\RST\Parser;

class ReST extends OptimizableFilter
{
    public function __construct(private readonly Parser $parser, $forceOptimization = false)
    {
        parent::__construct($forceOptimization);
    }

    public function filter($content, array $context, $options)
    {
        return $this->parser->parse($content);
    }
}
