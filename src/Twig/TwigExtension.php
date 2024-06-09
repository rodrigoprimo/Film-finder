<?php

namespace App\Twig;

use Twig\TwigFilter;
use Twig\TwigFunction;
use Twig\Extension\AbstractExtension;
use Doctrine\Common\Collections\Collection;

class TwigExtension extends AbstractExtension
{
    /**
     * @return array <mixed>
     */
    public function getFilters(): array
    {
        return [
            // If your filter generates SAFE HTML, you should add a third
            // parameter: ['is_safe' => ['html']]
            // Reference: https://twig.symfony.com/doc/3.x/advanced.html#automatic-escaping
            new TwigFilter('is_available', [$this, 'isAvailable']),
            new TwigFilter('unique_sellers_count', [$this, 'getUniqueSellersCount'])
        ];
    }

    /**
     * @return array <mixed>
     */
    public function getFunctions(): array
    {
        return [
            new TwigFunction('price_range', [$this, 'priceRange']),
        ];
    }

    /**
     * @return string
     * @param  Collection $prices
     */
    public function priceRange(Collection $prices): string
    {
        $currentPrices = array();
        foreach ($prices as $price) {
            $currentPrices[] = $price->getCurrentPrice();
        }
        sort($currentPrices);
        return count($prices) === 1 ?
            implode($currentPrices) . '€' :
            reset($currentPrices) . '€' . ' - ' . end($currentPrices) . '€';
    }

    /**
     * @return boolean
     * @param  Collection $prices
     */
    public function isAvailable(Collection $prices): bool
    {
        $availableItem = [];
        foreach ($prices as $price) {
            $availableItem[] = $price->isAvailable();
        }
        return in_array(true, $availableItem);
    }

    /**
     * @param  Collection $prices
     * @return integer
     */
    public function getUniqueSellersCount(Collection $prices): int
    {
        $uniqueSellers = [];
        foreach ($prices as $price) {
            $sellerName = $price->getSeller()->getName();
            if (!in_array($sellerName, $uniqueSellers)) {
                $uniqueSellers[] = $sellerName;
            }
        }
        return count($uniqueSellers);
    }
}
