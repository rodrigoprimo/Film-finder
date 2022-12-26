<?php

namespace App\DataFixtures;

use App\Entity\RawProduct;
use App\Service\ScraperService;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;

class RawProductFixtures extends Fixture implements FixtureGroupInterface
{
    /**
     * @var ScraperService
     */
    private ScraperService $scraperService;

    /**
     * @param  ScraperService $scraperService
     */
    public function __construct(ScraperService $scraperService)
    {
        $this->scraperService = $scraperService;
    }

    /**
     * @param  ObjectManager $manager
     * @return void
     */
    public function load(ObjectManager $manager): void
    {
        $rawData = new ArrayCollection();
        $rawData->add($this->scraperService->getNationPhotoData());
        $rawData->add($this->scraperService->getLaboArgentiqueData());
        foreach ($rawData as $data) {
            foreach ($data as $item) {
                $product = new RawProduct();
                $product->setName($item->getName())
                    ->setPrice($item->getPrice())
                    ->setIsAvailable($item->getIsAvailable())
                    ->setProductUrl($item->getProductUrl())
                    ->setSeller($item->getSeller());
                $manager->persist($product);
            }
        }
        $manager->flush();
    }

    /**
     * @return mixed[] 
     */
    public static function getGroups(): array
    {
        return ['raw_product'];
    }
}
