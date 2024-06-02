<?php

namespace App\Service;

use App\Entity\Pose;
use App\Entity\Brand;
use App\Entity\Price;
use App\Entity\Format;
use App\Entity\RawProduct;
use App\Entity\Sensibility;
use App\Repository\SellerRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

class DataExtractionService
{
const AUTO_MATCH_ENTITIES = [/* Brand::class,  */Format::class, Pose::class/* , Sensibility::class */]; // A garder pour la création de nouveaux produits en base.

    public function __construct(
        private EntityManagerInterface $em,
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

        foreach (self::AUTO_MATCH_ENTITIES as $property) {
            $this->matchProperties($price, $property, $sourceString);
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

    private function extractSpoolProperties(string $sourceString): ?float
    {
        preg_match('/(30(,|.)5)|17/i', $sourceString, $matches);
        if (!empty($matches)) {
            $sourceString = str_replace($matches[0], '', $sourceString);
            return (float) trim(str_replace(',', '.', $matches[0]));
        }
        return null;
    }

    private function matchProperties(Price $price, string $entity, string $sourceString)
    {
        $repo = $this->em->getRepository($entity);
        foreach ($repo->findBy([], ['id' => 'DESC']) as $value) {
                preg_match('/' . $value->__toString() . '/i', $sourceString, $matches);
                if (!empty($matches)) {
                    $price->$repo = trim($matches[0]); // Repo implements Stringable
                    $sourceString = str_replace($matches[0], '', $sourceString);
                }
        }
        return $price;
    }
}
