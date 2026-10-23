<?php

namespace MtHaml\Filter\Less;

use MtHaml\Filter\Less;

class LeafoLess extends Less
{
    public function __construct(private readonly \lessc $less)
    {
    }

    public function getCss($content, array $context, $options)
    {
        return $this->less->compile($content);
    }
}
