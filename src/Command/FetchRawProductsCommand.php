<?php

namespace App\Command;

use App\Entity\RawProduct;
use App\Repository\SellerRepository;
use App\Service\ScraperService;
use Symfony\Component\Console\Command\Command;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'fetch:raw-products',
    description: 'Populate database raw_product table',
)]
class FetchRawProductsCommand extends Command
{
    public function __construct(
        private ScraperService $scraperService, 
        private EntityManagerInterface $manager,
        private SellerRepository $sellerRepository
        )
    {
        parent::__construct();
    }

    protected function configure(): void
    {
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $rawData = new ArrayCollection();
        $rawData->add($this->scraperService->getNationPhotoData());
        $rawData->add($this->scraperService->getLaboArgentiqueData());
        foreach ($rawData as $data) {
            foreach ($data as $item) {
                $product = new RawProduct();
                $product->setName($item->getLabel())
                    ->setPrice($item->getCurrentPrice())
                    ->setIsAvailable($item->isAvailable())
                    ->setProductUrl($item->getProductUrl())
                    ->setSeller($item->getSeller()->getName());
                $this->manager->persist($product);
            }
        }
        $this->manager->flush();

        return Command::SUCCESS;
    }
}
