<?php

namespace App\Service;

use App\Entity\Price;
use App\Entity\RawProduct;
use App\Helper\StringHelper;
use App\Repository\SellerRepository;
use App\Repository\RawProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\BrowserKit\HttpBrowser;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class FetchService {

     /**
     * @var Collection|null
     */
    private ?Collection $mergedData;

    public function __construct(
        private ParameterBagInterface $parameters,
        private EntityManagerInterface $em,
        private DenormalizerInterface $denormalizer,
        private RawProductRepository $rawProductRepository,
        private SellerRepository $sellerRepository,
        private SerializerInterface $serializer,
        
    ) {
        $this->mergedData = new ArrayCollection();
    }

    /**
     * @return Collection
     */
    public function getNationPhotoData(): Collection
    {
        $pageCount = 1;
        $data = new ArrayCollection();
        while ($this->nationPhotoFetchPage($pageCount)) {

            $data->add($this->nationPhotoFetchPage($pageCount));
            $pageCount++;
        }
        return $this->mergeData($data);
    }

    /**
     * @return Collection
     */
    public function getLaboArgentiqueData(): Collection
    {
        $pageCount = 1;
        $data = new ArrayCollection();
        while ($this->laboArgentiqueFetchPage($pageCount)) {

            $data->add($this->laboArgentiqueFetchPage($pageCount));
            $pageCount++;
        }
        return $this->mergeData($data);
    }

    /**
     * @param  string     $seller
     * @return Collection
     */
    public function getStaticData(string $seller): Collection
    {
        $data = $this->rawProductRepository->findBy(['seller' => $seller]);
        $splittedData = new ArrayCollection();;
        foreach ($data as $item) {
            $splittedData->add($this->serializer->normalize($item));
        }
        return $splittedData;
    }


    private function nationPhotoFetchPage(int $page = 1): array
    {
        $client = new HttpBrowser();
        $crawler = $client->request('GET', $this->parameters->get('nation_photo_url') . '?page=' . $page);

        $data = $crawler->filter('.product-miniature')->each(
            function ($node) {
                $productName =  $node->filter('h3')->text();
                $productPrice = str_replace(',', '.', $node->filter('.price')->text());
                $isAvailable = empty($node->filter('.product-flags')->text());
                $productUrl = $node->filter('.thumbnail-container > a')->attr('href');

                $item =  array(
                    'name' => StringHelper::formatProductName($productName),
                    'price' => floatval($productPrice),
                    'is_available' => $isAvailable,
                    'product_url' => $productUrl,
                    'seller' => $this->sellerRepository->findOneByName('Nation Photo')
                );
                $price = $this->denormalizer->denormalize($item, Price::class);
                $price->setSeller($item['seller']);
                return $price;
            }
        );
        return $data;
    }

    /**
     * @param  integer $page
     * @return Product[]
     */
   /*  public function laboArgentiqueFetchPage(int $page = 1): array
    {
        $client = new HttpBrowser();
        $crawler = $client->request('GET', $this->parameters->get('labo_argentique_url') . '?page=' . $page);
        $data = $crawler->filter('.product-miniature')->each(
            function ($node) {
                $productName =  $node->filter('.product-title')->text();
                $productPrice = str_replace(',', '.', $node->filter('.product-price-and-shipping span:nth-of-type(2)')->text());
                $isAvailable = !preg_match('/disabled/', $node->filter('.btn-quick_add_cart')->attr('class'));
                $productUrl = $node->filter('.product-thumbnail > a')->attr('href');

                $item =  array(
                    'name' => StringHelper::formatProductName($productName),
                    'price' => floatval($productPrice),
                    'is_available' => $isAvailable,
                    'product_url' => $productUrl,
                    'seller' => $this->sellerRepository->findOneByName('Labo Argentique')
                );
                $price = $this->denormalizer->denormalize($item, Price::class);
                $price->setSeller($item['seller']);
                return $price;
            }
        );
        return $data;
    } */

    private function fetchStorePage(string $url, int $page = 1): array
    {
        $client = new HttpBrowser();
        $crawler = $client->request('GET', $url . '?page=' . $page);
        $data = $crawler->filter('.product-miniature')->each(
            function ($node, $url) {
                $name =  $node->filter('.product-title')->text();
                $productName = StringHelper::formatProductName($name);
                $productPrice = str_replace(',', '.', $node->filter('.product-price-and-shipping span:nth-of-type(2)')->text());
                $isAvailable = !preg_match('/disabled/', $node->filter('.btn-quick_add_cart')->attr('class'));
                $productUrl = $node->filter('.product-thumbnail > a')->attr('href');

                $seller = $this->sellerRepository->findOneByUrl($url);

                return new RawProduct($productName, $productPrice, $isAvailable, $productUrl, $seller);
            }
        );

        return $data; // Datas pour une page.
    }

    private function parseStore(string $seller){

       
     
    }


    /**
     * @param  Collection $data
     * @return Collection
     */
    private function mergeData(Collection $data): Collection
    {
        $mergedData = new ArrayCollection();
        foreach ($data as $page) {
            foreach ($page as $item) {
                $mergedData->add($item);
            }
        }
        return $mergedData;
    }

}

