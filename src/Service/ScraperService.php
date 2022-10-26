<?php

namespace App\Service;

use App\Collection\FilmCollection;
use App\Dto\ProductDto;
use Goutte\Client;
use App\Entity\Product;
use ArrayObject;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class ScraperService {

    private ParameterBagInterface $parameters;
    private DenormalizerInterface $denormalizer;

    public function __construct(ParameterBagInterface $parameters, DenormalizerInterface $denormalizer){
        $this->parameters = $parameters;
        $this->denormalizer = $denormalizer;
        
    }



public function nationPhotoScraper(){
   
    $pageCount = 0;
    $data = [];
    $mergedData = [];

    while ($this->nationPhotoFetchPage($pageCount)) {

        $data[] = $this->nationPhotoFetchPage($pageCount);
        $pageCount++;
    }

    foreach ($data as $page){
        foreach ($page as $item){
           $mergedData[] = $this->denormalizer->denormalize($item, ProductDto::class);
        
        }
    }
    return $mergedData;
}

    
    public function nationPhotoFetchPage($page = 1)
    {
        $client = new Client();

        $crawler = $client->request('GET', $this->parameters->get('nation_photo_url') .'?page=' . $page);

        if ($crawler) {
            $data = $crawler->filter('.product-miniature')->each(
                function ($node) {

                    $productName =  $node->filter('h3')->text();
                    $productPrice = str_replace(',', '.', $node->filter('.price')->text());
                    $isAvailable = empty($node->filter('.product-flags')->text());
                    $productUrl = $node->filter('.thumbnail-container > a')->attr('href');
                 
                    return array(
                        'name' => $productName,
                        'price' => floatval($productPrice),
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