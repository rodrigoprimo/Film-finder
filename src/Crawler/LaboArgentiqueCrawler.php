<?php

namespace App\Crawler;

use App\Entity\RawProduct;
use App\Helper\StringHelper;
use Symfony\Component\DomCrawler\Crawler;

final class LaboArgentiqueCrawler extends AbstractCrawler
{

    const SELLER_NAME = 'Labo Argentique';
    protected string $url = 'https://labo-argentique.com/10-pellicule-photo';

    /**
     * @return Crawler
     */
    protected function filterHtml(): Crawler
    {
        return $this->crawler->filter('.product-miniature');
    }

    /**
     * @param  mixed      $node
     * @param  mixed      $url
     * @return RawProduct
     */
    protected function parseHtml($node, $url): RawProduct
    {
        $name =  $node->filter('.product-title')->text();
        $productName = StringHelper::formatProductName($name);
        $productPrice = str_replace(',', '.', $node->filter('.product-price-and-shipping span:nth-of-type(2)')->text());
        $isAvailable = !preg_match('/disabled/', $node->filter('.btn-quick_add_cart')->attr('class'));
        $productUrl = $node->filter('.product-thumbnail > a')->attr('href');
        $seller = $this->sellerRepository->findOneBy(['name' => self::SELLER_NAME]);

        return new RawProduct($productName, (float) $productPrice, $isAvailable, $productUrl, $seller);
    }
}
