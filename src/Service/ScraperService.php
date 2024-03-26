<?php

namespace App\Service;

use App\Dto\StockDto;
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
use Symfony\Component\Serializer\SerializerInterface;

class ScraperService
{
    /**
     * @var Collection|null
     */
    private ?Collection $mergedData;

    public function __construct(
        private ParameterBagInterface $parameters,
        private DenormalizerInterface $denormalizer,
        private RawProductRepository $rawProductRepository,
        private SellerRepository $sellerRepository,
        private SerializerInterface $serializer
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


    public function splitReferences(string $itemName): StockDto
    {
        $stock = new StockDto();
        foreach (BrandEnum::cases() as $brand) {
            preg_match('/' . $brand->value . ' /', $itemName, $matches);
            if (!empty($matches)) {
                $stock->setBrand(trim($matches[0]));
                $itemName = str_replace($matches[0], '', $itemName);
            }
        }

        foreach (FormatEnum::cases() as $format) {
            preg_match('/' . addslashes($format->value) . '/i', $itemName, $matches);
            if (!empty($matches)) {
                $format = in_array($matches[0], [
                    constant('App\Enum\FormatEnum::FORMAT_135')->value,
                    constant('App\Enum\FormatEnum::FORMAT_35MM')->value
                ]) ? '135' : $matches[0];

                $stock->setFormat(trim($format));
                $itemName = str_replace($matches[0], '', $itemName);
            }
        }

        foreach (PosesEnum::cases() as $poses) {
            preg_match('/' . $poses->value . '/', $itemName, $matches);
            if (!empty($matches)) {
                $stock->setPoses(trim($matches[0]));
                $itemName = str_replace($matches[0], '', $itemName);
            }
        }

        foreach (SensibilityEnum::cases() as $iso) {
            preg_match('/' . $iso->value . ' /', $itemName, $matches);
            if (!empty($matches)) {
                $stock->setIso(trim($matches[0]));
                $itemName = str_replace($matches[0], '', $itemName);
            }
        }

        $prefixquantityTokens = ['X', 'PACK DE'];
        $suffixQuantityTokens = ['VUES', 'PLANS-FILMS', 'ROULEAUX', 'FILMS'];

        preg_match('/(30(,|.)5)|17/', $itemName, $matches);
        if (!empty($matches)) {
            $stock->setSpoolLength(trim($matches[0]));
            $stock->setSpool(true);
            $itemName = str_replace($matches[0], '', $itemName);
        }

        preg_match('/(?<!\S)(?:' . implode('|', $prefixquantityTokens) . ')\s?(\d+)/i', $itemName, $matches);
        if (!empty($matches)) {
            $stock->setQuantity(trim($matches[1]));
            $itemName = str_replace($matches[0], '', $itemName);
        }

        preg_match('/(\d+)\s(?:' . implode('|', $suffixQuantityTokens) . ')/i', $itemName, $matches);
        if (!empty($matches)) {
            $stock->setQuantity(trim($matches[1]));
            $itemName = str_replace($matches[0], '', $itemName);
        }
        $stock->setName($itemName);
        return $stock;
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
