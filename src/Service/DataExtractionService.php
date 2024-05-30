<?php

namespace App\Service;

use App\Entity\Price;
use App\Entity\RawProduct;
use App\Repository\PoseRepository;
use App\Repository\BrandRepository;
use App\Repository\FormatRepository;
use App\Repository\SellerRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\SensibilityRepository;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

class DataExtractionService
{
    public function __construct(
        private EntityManagerInterface $em,
        private FormatRepository $formatRepository,
        private SensibilityRepository $sensibilityRepository,
        private BrandRepository $brandRepository,
        private PoseRepository $poseRepository,
        private SellerRepository $sellerRepository,
        private DenormalizerInterface $denormalizer
    ) {
    }

    public function extractValues(RawProduct $item)
    {
        $price = $this->denormalizer->denormalize($item, Price::class);
        $sourceString = $price->getLabel();
        $spoolLength = $this->extractSpoolProperties($sourceString);
        $quantity =  $this->extractProductQuantity($sourceString);
        $price->setSeller($this->sellerRepository->findOneBy(['name' => $item->getSeller()->getName()]))
            ->setSpool($spoolLength ?? false)
            ->setSpoolLength($spoolLength)
            ->setQuantity($spoolLength ? 1 : $quantity);

        foreach ($price as $key => $property) {
            $entityClassName = 'App\Entity\\' . ucfirst($key);
            if (!class_exists($entityClassName) || in_array($key, ['product'])) {
                continue;
            }
            $repo = $this->em->getRepository($entityClassName);
            foreach ($repo->findBy([], ['id' => 'DESC']) as $value) {
                preg_match('/' . $value->__toString() . '/i', $sourceString, $matches);
                if (!empty($matches) && $key != 'seller') { // TO DO CLEANUP
                    $price->$key = trim($matches[0]); 
                    $sourceString = str_replace($matches[0], '', $sourceString);
                }
            }
        }
        return $price;
    }

    private function extractProductQuantity(string $sourceString)
    {
        $prefixquantityTokens = ['X', 'PACK DE', 'BOITE DE'];
        $suffixQuantityTokens = ['VUES', 'PLANS-FILMS', 'ROULEAUX', 'FILMS'];
        $quantityPrefixPattern = '/(?<!\S)(?:' . implode('|', $prefixquantityTokens) . ')\s?(\d+)/i';
        $quantitySuffixPattern = '/(\d+)\s(?:' . implode('|', $suffixQuantityTokens) . ')/i';

        preg_match($quantityPrefixPattern, $sourceString, $prefixMatches);
        preg_match($quantitySuffixPattern, $sourceString, $suffixMatches);

        foreach ([$prefixMatches, $suffixMatches] as $matches) {
            if (!empty($matches)) {
                $sourceString = str_replace($matches[0], '', $sourceString);
                return trim($matches[1]);
            }
        }
        return 1;
    }

    private function extractSpoolProperties(string $sourceString)
    {
        preg_match('/(30(,|.)5)|17/i', $sourceString, $matches);
        if (!empty($matches)) {
            $sourceString = str_replace($matches[0], '', $sourceString);
            return (float) trim(str_replace(',', '.', $matches[0]));
        }
    }
}
