<?php

namespace App\Crawler;

use App\Entity\RawProduct;
use App\Helper\StringHelper;

final class LaboArgentiqueCrawler extends AbstractCrawler {

    protected string $url = 'https://labo-argentique.com/10-pellicule-photo';

    protected function fetchStorePage(int $page = 1): array
    {
        $crawler = $this->client->request('GET', $this->url . '?page=' . $page);
        $data = $crawler->filter('.product-miniature')->each(
            function ($node, $url) {
                $name =  $node->filter('.product-title')->text();
                $productName = StringHelper::formatProductName($name);
                $productPrice = str_replace(',', '.', $node->filter('.product-price-and-shipping span:nth-of-type(2)')->text());
                $isAvailable = !preg_match('/disabled/', $node->filter('.btn-quick_add_cart')->attr('class'));
                $productUrl = $node->filter('.product-thumbnail > a')->attr('href');

              
                $seller = $this->sellerRepository->findOneBy(['url' => 'https://labo-argentique.com/']);

                return new RawProduct($productName, (float) $productPrice, $isAvailable, $productUrl, $seller);
            }
        );

        return $data; // Datas pour une page.  
    }
}

