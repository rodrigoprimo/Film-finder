<?php

namespace App\Service;

use Goutte\Client;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class ScraperService
{

    private ParameterBagInterface $parameterBagInterface;

    public function __construct(ParameterBagInterface $parameterBagInterface)
    {

        $this->parameterBagInterface = $parameterBagInterface;
    }

    public function NationPhotoScraper()
    {

        $pageCount = 0;
        $data = [];
        $mergedData = [];

        while ($this->nationPhotoFetchPage($pageCount)) {

            $data[] = $this->nationPhotoFetchPage($pageCount);
            $pageCount++;
        }

        foreach ($data as $page) {
            foreach ($page as $item) {
                array_push($mergedData, $item);
            }
        }

        return $mergedData;
    }


    public function nationPhotoFetchPage($page = 1)
    {
        $client = new Client();

        $crawler = $client->request('GET', $this->parameterBagInterface->get('nation_photo_url') . '?page=' . $page);

        if ($crawler) {
            $data = $crawler->filter('.product-miniature')->each(
                function ($node) {

                    $productName =  $node->filter('h3')->text();
                    $productPrice = str_replace(',', '.', $node->filter('.price')->text());
                    $isAvailable = $node->filter('.product-flags')->text() === 'indisponible' ? false : true;
                    $productUrl = $node->filter('.thumbnail-container > a')->attr('href');

                    return array(
                        'product_name' => $productName,
                        'product_price' => floatval($productPrice),
                        'is_available' => $isAvailable,
                        'product_url' => $productUrl
                    );
                }
            );

            return $data;
        }

        return null;
    }
}
