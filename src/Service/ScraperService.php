<?php

namespace App\Service;

use Goutte\Client;
use App\Dto\ProductDto;
use App\Enum\BrandEnum;
use App\Enum\PosesEnum;
use App\Enum\FormatEnum;
use App\Helper\StringHelper;
use App\Enum\SensibilityEnum;
use App\Repository\RawProductRepository;
use Doctrine\Common\Collections\Collection;
use App\DataTransformer\ProductToDtoTransformer;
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

    /**
     * @var ProductToDtoTransformer
     */
    private ProductToDtoTransformer $productTransformer;

    /**
     * @param  ParameterBagInterface   $parameters
     * @param  DenormalizerInterface   $denormalizer
     * @param  RawProductRepository    $rawProductRepository
     * @param  ProductToDtoTransformer $productTransformer
     */
    public function __construct(
        ParameterBagInterface $parameters,
        DenormalizerInterface $denormalizer,
        RawProductRepository $rawProductRepository,
        ProductToDtoTransformer $productTransformer
    ) {
        $this->parameters = $parameters;
        $this->denormalizer = $denormalizer;
        $this->mergedData = new ArrayCollection();
        $this->rawProductRepository = $rawProductRepository;
        $this->productTransformer = $productTransformer;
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
           
            $dto = $this->productTransformer->transform($item);
            //$splittedItem = $this->splitReferences($dto);
            $splittedData->add($item);
        }
        return $splittedData;
    }

    /**
     * @param  integer $page
     * @return ProductDto[]
     */
    private function nationPhotoFetchPage(int $page = 1): array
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
                    'name' => StringHelper::formatProductName($productName),
                    'price' => floatval($productPrice),
                    'is_available' => $isAvailable,
                    'product_url' => $productUrl,
                    'seller' => 'Nation Photo'
                );
                return  $this->denormalizer->denormalize($item, ProductDto::class);
            }
        );
        return $data;
    }

    /**
     * @param  integer $page
     * @return ProductDto[]
     */
    public function laboArgentiqueFetchPage(int $page = 1): array
    {
        $client = new Client();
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
                    'seller' => 'Labo Argentique'
                );
                return  $this->denormalizer->denormalize($item, ProductDto::class);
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
     * @param  ProductDto $item
     * @return ProductDto
     */
    public function splitReferences(ProductDto $item): ProductDto
    {
        $itemReference = $item->getName();
        foreach (BrandEnum::cases() as $brand) {
            preg_match('/' . $brand->value . ' /', $item->getName(), $matches);
            if (!empty($matches)) {
                $item->setBrand(trim($matches[0]));
                $itemReference = str_replace($matches[0], '', $itemReference);
            }
        }

        foreach (FormatEnum::cases() as $format) {
            preg_match('/' . $format->value . '/', $item->getName(), $matches);
            if (!empty($matches)) {
                $item->setFormat(trim($matches[0]));
                $itemReference = str_replace($matches[0], '', $itemReference);
            }
        }

        foreach (PosesEnum::cases() as $poses) {
            preg_match('/' . $poses->value . '/', $item->getName(), $matches);
            if (!empty($matches)) {
                $item->setPoses(trim($matches[0]));
                $itemReference = str_replace($matches[0], '', $itemReference);
            }
        }

        foreach (SensibilityEnum::cases() as $sensibility) {
            preg_match('/' . $sensibility->value . ' /', $item->getName(), $matches);
            if (!empty($matches)) {
                $item->setSensibility(trim($matches[0]));
                $itemReference = str_replace($matches[0], '', $itemReference);
            }
        }
        $item->setReference(StringHelper::formatProductReference($itemReference));
        return $item;
    }

    /**
     * @param  Collection $data
     * @return void
     * @phpstan-ignore-next-line
     */
    private function addToMergedData(Collection $data): void
    {
        foreach ($data as $page) {
            foreach ($page as $item) {
                $this->splitReferences($item);
                $this->mergedData->add($item);
            }
        }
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
                $this->splitReferences($item);
                $mergedData->add($item);
            }
        }
        return $mergedData;
    }
}
