<?php

namespace App\Service;

use App\Dto\StockDto;
use App\Entity\Price;
use App\Entity\Product;
use App\Helper\StringHelper;
use App\Repository\BrandRepository;
use App\Repository\FormatRepository;
use App\Repository\RawProductRepository;
use App\Repository\SellerRepository;
use App\Repository\SensibilityRepository;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\BrowserKit\HttpBrowser;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\EntityManagerInterface;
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
        private EntityManagerInterface $em,
        private DenormalizerInterface $denormalizer,
        private RawProductRepository $rawProductRepository,
        private SellerRepository $sellerRepository,
        private SerializerInterface $serializer,
        private FormatRepository $formatRepository,
        private SensibilityRepository $sensibilityRepository,
        private BrandRepository $brandRepository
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

    public function extractValues(string $sourceString)
    {
        $stockProperties = [
            'fullLabel' => $sourceString,
            'brand' => null,
            'format' => null,
            'name' => null,
            'pose' => null,
            'sensibility' => null,
            'quantity' => null,
            'spool' => false,
            'spoolLength' => null
        ];

        foreach ($stockProperties as $key => $property) {
            if ($key == 'quantity') {
                $stockProperties[$key] = $this->getProductQuantity($sourceString);
            }

            if ($key == 'spool') {
                $stockProperties = $this->getSpoolProperties($sourceString, $stockProperties);
            }

            $entityClassName = 'App\Entity\\' . ucfirst($key);
            if (!class_exists($entityClassName)) {
                continue;
            }

            $repo = $this->em->getRepository($entityClassName);
            foreach ($repo->findBy([], ['id' => 'DESC']) as $value) {
                preg_match('/' . $value->__toString() . '/i', $sourceString, $matches);
                if (!empty($matches)) {
                    $stockProperties[$key] = trim($matches[0]);
                    $sourceString = str_replace($matches[0], '', $sourceString);
                }
            }
        }

        extract($stockProperties);
        return new StockDto(
            $fullLabel,
            $brand,
            $format,
            $name,
            $pose,
            $sensibility,
            $quantity,
            $spool,
            $spoolLength
        );
    }

    private function getProductQuantity(string $sourceString)
    {
        $prefixquantityTokens = ['X', 'PACK DE'];
        $suffixQuantityTokens = ['VUES', 'PLANS-FILMS', 'ROULEAUX', 'FILMS'];
        $quantityPrefixPattern = '/(?<!\S)(?:' . implode('|', $prefixquantityTokens) . ')\s?(\d+)/i';
        $quantitySuffixPattern = '/(\d+)\s(?:' . implode('|', $suffixQuantityTokens) . ')/i';

        preg_match($quantityPrefixPattern, $sourceString, $matches);
        preg_match($quantitySuffixPattern, $sourceString, $matches);

        if (!empty($matches)) {
            $sourceString = str_replace($matches[0], '', $sourceString);
            return (int) trim($matches[1]);
        }
    }

    private function getSpoolProperties(string $sourceString, array $stockProperties)
    {
        preg_match('/(30(,|.)5)|17/i', $sourceString, $matches);
        if (!empty($matches)) {
            $sourceString = str_replace($matches[0], '', $sourceString);
            $stockProperties['spoolLength'] = trim($matches[0]);
            $stockProperties['spool'] = true;
        }
        return $stockProperties;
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
