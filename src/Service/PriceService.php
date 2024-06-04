<?php


namespace App\Service;

use App\Entity\Price;
use App\Entity\RawProduct;
use TeamTNT\TNTSearch\TNTSearch;
use App\Repository\PriceRepository;
use App\Repository\FormatRepository;
use App\Repository\SellerRepository;
use App\Repository\ProductRepository;
use TeamTNT\TNTSearch\Stemmer\PorterStemmer;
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
        $this->createTNTSearchIndex($tntSearch);
        $tntSearch->selectIndex("analog_finder.index");
        echo 'TNT Search analog_finder index initialized.' . PHP_EOL;
        return $tntSearch;
    }

    /**
     * @param  TNTSearch $tntSearch
     * @return void
     */
    public function createTNTSearchIndex(TNTSearch $tntSearch): void
    {
        $indexer = $tntSearch->createIndex('analog_finder.index');
        $tntSearch->setStemmer(new PorterStemmer());
        $indexer->query('SELECT id, name, format, brand FROM product;');
        $indexer->run();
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
