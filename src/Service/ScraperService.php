<?php

namespace App\Service;

use Goutte\Client;

class ScraperService {

public const NATION_PHOTO_URL = 'https://www.nationphoto.com/fr/132-films-135';



public function NationPhotoScraper(){
   
    $pageCount = 0;
    $data = [];
    $mergedData = [];

    while ($this->nationPhotoFetchPage($pageCount)) {

        $data[] = $this->nationPhotoFetchPage($pageCount);
        $pageCount++;
    }

    foreach ($data as $page){
        foreach ($page as $item){
            array_push($mergedData, $item);
        
        }
    }

    return $mergedData;
}

    
    public function nationPhotoFetchPage($page = 1)
    {
        $client = new Client();

        $crawler = $client->request('GET', self::NATION_PHOTO_URL .'?page=' . $page);

        if ($crawler) {
            $data = $crawler->filter('.product-miniature')->each(
                function ($node) {

                    $productName =  $node->filter('h3')->text();
                    $productPrice = str_replace(',', '.',$node->filter('.price')->text());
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