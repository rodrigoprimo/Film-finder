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
    public const AUTO_MATCH_ENTITIES = [
        Brand::class,
        Format::class,
        Pose::class,
        Sensibility::class
        ]; // A garder pour la création de nouveaux produits en base.

    /**
     * @param  EntityManagerInterface $em
     * @param  SellerRepository       $sellerRepository
     * @param  DenormalizerInterface  $denormalizer
     */
    public function __construct(
        private EntityManagerInterface $em,
        private SellerRepository $sellerRepository,
        private DenormalizerInterface $denormalizer
    ) {
    }

    /**
     * @param  RawProduct $item
     * @return Price
     */
    public function extractValues(RawProduct $item): Price
    {
        $price = $this->denormalizer->denormalize($item, Price::class);
        $sourceString = $price->getLabel();
        $spoolLength = $this->extractSpoolProperties($sourceString);
        $quantity =  $this->extractProductQuantity($sourceString);
        $price->setSeller($this->sellerRepository->findOneBy(['name' => $item->getSeller()->getName()]))
            ->setSpool($spoolLength ? true : false)
            ->setSpoolLength($spoolLength)
            ->setQuantity($spoolLength ? 1 : $quantity);

        foreach (self::AUTO_MATCH_ENTITIES as $property) {
            $this->matchProperties($price, $property, $sourceString);
        }

        return $price;
    }

    /**
     * @param  string  $sourceString
     * @return integer
     */
    private function extractProductQuantity(string $sourceString): int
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
                return (int) trim($matches[1]);
            }
        }
        return 1;
    }

    /**
     * @param  string     $sourceString
     * @return float|null
     */
    private function extractSpoolProperties(string $sourceString): ?float
    {
        preg_match('/(30(,|.)5)|17/i', $sourceString, $matches);
        if (!empty($matches)) {
            $sourceString = str_replace($matches[0], '', $sourceString);
            return (float) trim(str_replace(',', '.', $matches[0]));
        }
        return null;
    }

    /**
     * @param  Price  $price
     * @param  string $entity
     * @param  string $sourceString
     * @return Price
     */
    private function matchProperties(Price $price, string $entity, string $sourceString): Price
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
