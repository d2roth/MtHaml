<?php

namespace MtHaml\Target;

use MtHaml\NodeVisitor\TwigRenderer;
use MtHaml\Environment;

class Twig extends TargetAbstract
{
    public function __construct(array $options = [])
    {
        parent::__construct($options + [
            'midblock_regex' => '/(?:-\s*)?(?:else\b|elseif\b)/A',
        ]);
    }

    public function getDefaultRendererFactory()
    {
        return fn(Environment $env, array $options) => new TwigRenderer($env);
    }
}
