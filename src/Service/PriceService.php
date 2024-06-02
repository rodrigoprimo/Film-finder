<?php


namespace App\Service;

use App\Entity\Price;
use App\Entity\RawProduct;
use TeamTNT\TNTSearch\TNTSearch;
use App\Repository\PriceRepository;
use App\Repository\FormatRepository;
use App\Repository\ProductRepository;
use App\Repository\SellerRepository;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class PriceService
{
    public TNTSearch $tntSearch;

    /**
     * @param  ParameterBagInterface $parameters
     * @param  FormatRepository      $formatRepository
     * @param  PriceRepository       $priceRepository
     * @param  SellerRepository      $sellerRepository
     * @param  ProductRepository     $productRepository
     * @param  DataExtractionService $dataExtractionService
     */
    public function __construct(
        private ParameterBagInterface $parameters,
        private FormatRepository $formatRepository,
        private PriceRepository $priceRepository,
        private SellerRepository $sellerRepository,
        private ProductRepository $productRepository,
        private DataExtractionService $dataExtractionService
    ) {
        $this->tntSearch = $this->initTNTSearch();
    }

    /**
     * @return TNTSearch
     */
    public function initTNTSearch(): TNTSearch
    {
        $tntSearch = new TNTSearch();
        $tntSearch->loadConfig($this->parameters->get('TNTSearch'));
        $tntSearch->selectIndex("analog_finder.index");
        return $tntSearch;
    }

    /**
     * @param  Price      $price
     * @return array|null
     */
    public function matchProduct(Price $price): ?array
    {
        $match = $this->tntSearch->search(strtolower($price->getLabel()), 3);
        return !empty($match) && !empty($match['ids']) ? $match['ids'] : null;
    }

    /**
     * @param  RawProduct $item
     * @return void
     */
    public function createAndSavePrice(RawProduct $item): void
    {
        $price = $this->dataExtractionService->extractValues($item);
        $productId = $this->matchProduct($price);
        if ($productId) {
            $product = $this->productRepository->findOneById($productId[0]);
            $price->setProduct($product);
            $this->priceRepository->save($price);
        }
    }

    /**
     * @param  integer $productId
     * @return array
     */
    public function sortStockByFormat(int $productId): array
    {
        $prices = $this->priceRepository->findBy(['product' => $productId]);
        $sortedPrices = [];
        foreach ($prices as $price) {
            $sortedPrices[$price->getFormat()][$price->getSeller()->getName()][] = $price;
        }
        return $sortedPrices;
    }
}
