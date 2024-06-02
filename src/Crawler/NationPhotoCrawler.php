<?php

namespace App\Crawler;

use App\Entity\RawProduct;
use App\Helper\StringHelper;
use Symfony\Component\DomCrawler\Crawler;

final class NationPhotoCrawler extends AbstractCrawler
{
    const SELLER_NAME = 'Nation Photo';
    protected string $url = 'https://www.nationphoto.com/fr/132-films-135';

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
        $name =  $node->filter('h3')->text();
        $productName = StringHelper::formatProductName($name);
        $productPrice = str_replace(',', '.', $node->filter('.price')->text());
        $isAvailable = empty($node->filter('.product-flags')->text());
        $productUrl = $node->filter('.thumbnail-container > a')->attr('href');
        $seller = $this->sellerRepository->findOneBy(['name' => self::SELLER_NAME]);

        return new RawProduct($productName, (float) $productPrice, $isAvailable, $productUrl, $seller);
    }
}
