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

    public function initTNTSearch(): TNTSearch
    {
        $tntSearch = new TNTSearch();
        $tntSearch->loadConfig($this->parameters->get('TNTSearch'));
        $tntSearch->selectIndex("analog_finder.index");
        return $tntSearch;
    }

    public function matchProduct(Price $price): ?array
    {
        $match = $this->tntSearch->search(strtolower($price->getLabel()), 3);
        return !empty($match) && !empty($match['ids']) ? $match['ids'] : null;
    }

    public function createAndSavePrice(RawProduct $item){
        $price = $this->dataExtractionService->extractValues($item);
        $productId = $this->matchProduct($price);
        if ($productId) {
            $product = $this->productRepository->findOneById($productId[0]);
            $price->setProduct($product);
            $this->priceRepository->save($price);       
        }
    }
       
    public function getStockByFormat(int $productId)
    {
        $stockByFormat = [];
        foreach ($this->formatRepository->findAll() as $format) {
            $formatName = $format->getFormat();
            foreach ($this->sellerRepository->findAll() as $seller) {
                $queryBuilder = $this->priceRepository->createQueryBuilder('p');
                $queryBuilder->andWhere('p.product = :productId')
                    ->andWhere('p.format = :format')
                    ->andWhere('p.seller = :sellerId')
                    ->setParameter('productId', $productId)
                    ->setParameter('format', $formatName)
                    ->setParameter('sellerId', $seller->getId());

                $results = $queryBuilder->getQuery()->getResult();

                if (!empty($results)) {
                    $stockByFormat[$formatName][$seller->getName()] = $results;
                }
            }
        }

        return $stockByFormat;
    }
}
