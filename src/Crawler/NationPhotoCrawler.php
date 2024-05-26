<?php

namespace App\Crawler;

use App\Entity\RawProduct;
use App\Helper\StringHelper;

final class NationPhotoCrawler extends AbstractCrawler
{

    protected string $url = 'https://www.nationphoto.com/fr/132-films-135';

    protected function fetchStorePage(int $page = 1): array
    {
        $crawler = $this->client->request('GET', $this->url . '?page=' . $page);
        $data = $crawler->filter('.product-miniature')->each(
            function ($node, $url) {
                $name =  $node->filter('h3')->text();
                $productName = StringHelper::formatProductName($name);
                $productPrice = str_replace(',', '.', $node->filter('.price')->text());
                $isAvailable = empty($node->filter('.product-flags')->text());
                $productUrl = $node->filter('.thumbnail-container > a')->attr('href');

                $seller = $this->sellerRepository->findOneBy(['url' => 'https://www.nationphoto.com/']);

                return new RawProduct($productName, (float) $productPrice, $isAvailable, $productUrl, $seller);
            }
        );

        return $data; // Datas pour une page.  
    }
}
