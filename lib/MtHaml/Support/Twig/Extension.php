<?php

namespace MtHaml\Support\Twig;

use MtHaml\Environment;

class Extension extends \Twig\Extension\AbstractExtension
{
    public function __construct(private readonly ?Environment $mthaml = null)
    {
    }

    public function getFunctions(): array
    {
        return [
            new \Twig\TwigFunction('mthaml_attributes', 'MtHaml\Runtime::renderAttributes'),
            new \Twig\TwigFunction('mthaml_attribute_interpolation', 'MtHaml\Runtime\AttributeInterpolation::create'),
            new \Twig\TwigFunction('mthaml_attribute_list', 'MtHaml\Runtime\AttributeList::create'),
            new \Twig\TwigFunction('mthaml_object_ref_class', 'MtHaml\Runtime::renderObjectRefClass'),
            new \Twig\TwigFunction('mthaml_object_ref_id', 'MtHaml\Runtime::renderObjectRefId'),
        ];
    }

    public function getFilters(): array
    {
        if (null === $this->mthaml) {
            return [];
        }

        return [
            new \Twig\TwigFilter('mthaml_*', $this->filter(...), ['needs_context' => true, 'is_safe' => ['html']]),
        ];
    }

    public function filter(array $context, $name, $content)
    {
        return $this->mthaml->getFilter($name)->filter($content, $context, $this->mthaml->getOptions());
    }

    public function getName()
    {
        return 'mthaml';
    }
}
