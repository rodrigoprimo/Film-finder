<?php

namespace App\Twig;

use Twig\TwigFilter;
use Twig\TwigFunction;
use Twig\Extension\AbstractExtension;
use Doctrine\Common\Collections\Collection;

class TwigExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            // If your filter generates SAFE HTML, you should add a third
            // parameter: ['is_safe' => ['html']]
            // Reference: https://twig.symfony.com/doc/3.x/advanced.html#automatic-escaping
            new TwigFilter('is_available', [$this, 'isAvailable']),
        ];
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('price_range', [$this, 'priceRange']),
        ];
    }

    public function priceRange(Collection $prices)
    {
        $currentPrices = array();
        foreach ($prices as $price) {
            $currentPrices[] = $price->getCurrentPrice();
        }
        sort($currentPrices);
        return count($prices) === 1 ?
            $price->getCurrentPrice() . '€' :
            reset($currentPrices) . '€' . ' - ' . end($currentPrices) . '€';
    }

    public function isAvailable(Collection $prices){
        $availableItem = array();
        foreach ($prices as $price) {
            $availableItem[] = $price->isAvailable();
        }
        return in_array(true, $availableItem);
    }
}
