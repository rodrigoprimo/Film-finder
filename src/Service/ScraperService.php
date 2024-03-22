<?php

namespace App\Service;

use App\Entity\Price;
use App\Entity\Product;
use App\Enum\BrandEnum;
use App\Enum\PosesEnum;
use App\Enum\FormatEnum;
use App\Helper\StringHelper;
use App\Enum\SensibilityEnum;
use App\Repository\RawProductRepository;
use App\Repository\SellerRepository;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\BrowserKit\HttpBrowser;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class ScraperService
{
    /**
     * @var Collection|null
     */
    private ?Collection $mergedData;

    /**
     * @var ParameterBagInterface
     */
    private ParameterBagInterface $parameters;

    /**
     * @var DenormalizerInterface
     */
    private DenormalizerInterface $denormalizer;

    /**
     * @var RawProductRepository
     */
    private RawProductRepository $rawProductRepository;

    private SellerRepository $sellerRepository;

    /**
     * @param  ParameterBagInterface   $parameters
     * @param  DenormalizerInterface   $denormalizer
     * @param  RawProductRepository    $rawProductRepository
     */
    public function __construct(
        ParameterBagInterface $parameters,
        DenormalizerInterface $denormalizer,
        RawProductRepository $rawProductRepository,
        SellerRepository $sellerRepository
    ) {
        $this->parameters = $parameters;
        $this->denormalizer = $denormalizer;
        $this->mergedData = new ArrayCollection();
        $this->rawProductRepository = $rawProductRepository;
        $this->sellerRepository = $sellerRepository;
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
        $data = $this->rawProductRepository->findAllToArray();
        $splittedData = new ArrayCollection();
        //dd($data);
        foreach ($data as $item) {
            //$splittedItem = $this->splitReferences($dto);
            $splittedData->add($item);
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
    public function laboArgentiqueFetchPage(int $page = 1): array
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
    }

    /**
     * @return Collection|null
     */
    public function getMergedData(): ?Collection
    {
        return $this->mergedData;
    }

    /**
     * @param  Product $item
     * @return Product
     */
    public function splitReferences(string $itemName): Product
    {
        $product = new Product();
        foreach (BrandEnum::cases() as $brand) {
            preg_match('/' . $brand->value . ' /', $itemName, $matches);
            if (!empty($matches)) {
                $product->setBrand(trim($matches[0]));
                $itemName = str_replace($matches[0], '', $itemName);
            }
        }

        foreach (FormatEnum::cases() as $format) {
            preg_match('/' . $format->value . '/', $itemName, $matches);
            if (!empty($matches)) {
                $product->setFormat(trim($matches[0]));
                $itemName = str_replace($matches[0], '', $itemName);
            }
        }

        foreach (PosesEnum::cases() as $poses) {
            preg_match('/' . $poses->value . '/', $itemName, $matches);
            if (!empty($matches)) {
                $product->setPoses(trim($matches[0]));
                $itemName = str_replace($matches[0], '', $itemName);
            }
        }

        foreach (SensibilityEnum::cases() as $iso) {
            preg_match('/' . $iso->value . ' /', $itemName, $matches);
            if (!empty($matches)) {
                $product->setIso(trim($matches[0]));
                $itemName = str_replace($matches[0], '', $itemName);
            }
        }

         $product->setName($itemName);
        return $product;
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
                $this->splitReferences($item->getLabel());
                $mergedData->add($item);
            }
        }
        return $mergedData;
    }
}
