<?php

namespace MtHaml\Filter\Less;

use MtHaml\Filter\Less;

class OyejorgeLess extends Less
{
    public function __construct(private readonly \Less_Parser $less)
    {
    }

    protected function getCss($content, array $context, $options)
    {
        $this->less->Reset(\Less_Parser::$options);
        $this->less->parse($content);

        return $this->less->getCss();
    }
}
