<?php


namespace App\Service;

use App\Repository\FormatRepository;
use App\Repository\PriceRepository;
use App\Repository\SellerRepository;

class PriceService
{

    public function __construct(
        private FormatRepository $formatRepository,
        private PriceRepository $priceRepository,
        private SellerRepository $sellerRepository
    ) {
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

                if(!empty($results)){
                    $stockByFormat[$formatName][$seller->getName()] = $results;
                }        
            }
        }

        return $stockByFormat;
    }
}
