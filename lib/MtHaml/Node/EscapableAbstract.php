<?php

namespace MtHaml\Node;

use MtHaml\Escaping;

abstract class EscapableAbstract extends NodeAbstract
{
    private $escaping;

    public function getEscaping()
    {
        $this->escaping ??= new Escaping;

        return $this->escaping;
    }
}
