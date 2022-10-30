<?php

namespace App\Service;

use Goutte\Client;
use App\Dto\ProductDto;
use App\Enum\BrandEnum;
use App\Enum\PosesEnum;
use App\Enum\FormatEnum;
use App\Enum\SensibilityEnum;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class ScraperService
{

    private ParameterBagInterface $parameters;
    private DenormalizerInterface $denormalizer;

    public function __construct(ParameterBagInterface $parameters, DenormalizerInterface $denormalizer)
    {
        $this->parameters = $parameters;
        $this->denormalizer = $denormalizer;
    }



    public function nationPhotoScraper(): ArrayCollection
    {

        $pageCount = 1;
        $data = new ArrayCollection();
        $mergedData = new ArrayCollection();
        while ($this->nationPhotoFetchPage($pageCount)) {

            $data->add($this->nationPhotoFetchPage($pageCount));
            $pageCount++;
        }

        foreach ($data as $page) {
            foreach ($page as $item) {
                $this->splitReferences($item);
                $mergedData->add($item);
            }
        }
        return $mergedData;
    }

    /**
     * Undocumented function
     *
     * @param  integer $page
     * @return array<mixed>
     */
    public function nationPhotoFetchPage(int $page = 1): array
    {
        $client = new Client();

        $crawler = $client->request('GET', $this->parameters->get('nation_photo_url') . '?page=' . $page);

        $data = $crawler->filter('.product-miniature')->each(
            function ($node) {

                $productName =  $node->filter('h3')->text();
                $productPrice = str_replace(',', '.', $node->filter('.price')->text());
                $isAvailable = empty($node->filter('.product-flags')->text());
                $productUrl = $node->filter('.thumbnail-container > a')->attr('href');

                $item =  array(
                    'name' => $productName,
                    'price' => floatval($productPrice),
                    'is_available' => $isAvailable,
                    'product_url' => $productUrl
                );
               return  $this->denormalizer->denormalize($item, ProductDto::class);
            }
        );
        return $data;
    }

    private function splitReferences(ProductDto $item): ProductDto
    {
        foreach (BrandEnum::cases() as $brand) {
            preg_match('/' . $brand->value . '/', $item->getName(), $matches);
            if (!empty($matches)) {
                $item->setBrand($matches[0]);
            }
        }

        foreach (FormatEnum::cases() as $format) {
            preg_match('/' . $format->value . '/', $item->getName(), $matches);
            if (!empty($matches)) {
                $item->setFormat($matches[0]);
            }
        }

        foreach (PosesEnum::cases() as $poses) {
            preg_match('/' . $poses->value . '/', $item->getName(), $matches);
            if (!empty($matches)) {
                $item->setPoses($matches[0]);
            }
        }

        foreach (SensibilityEnum::cases() as $sensibility) {
            preg_match('/' . $sensibility->value . '/', $item->getName(), $matches);
            if (!empty($matches)) {
                $item->setSensibility($matches[0]);
            }
        }

        return $item;
    }
}
