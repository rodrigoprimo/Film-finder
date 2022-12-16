<?php

namespace App\Command;

use App\Entity\Price;
use App\Entity\Product;
use App\Repository\PriceRepository;
use App\Service\ScraperService;
use App\Repository\ProductRepository;
use App\Repository\SellerRepository;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'fetch:filmdata',
    description: 'Fetch all film data in database',
)]
class FetchFilmDataCommand extends Command
{
    private ProductRepository $productRepository;

    private SellerRepository $sellerRepository;

    private PriceRepository $priceRepository;

    private EntityManagerInterface $em;

    private ScraperService $scraperService;

    public function __construct(
        SellerRepository $sellerRepository,
        ProductRepository $productRepository,
        PriceRepository $priceRepository,
        EntityManagerInterface $em,
        ScraperService $scraperService
    ) {
        parent::__construct();
        $this->sellerRepository = $sellerRepository;
        $this->productRepository = $productRepository;
        $this->priceRepository = $priceRepository;
        $this->em = $em;
        $this->scraperService = $scraperService;
    }

    protected function configure(): void
    {
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $this->scraperService->nationPhotoScraper();
        $this->scraperService->laboArgentiqueScraper();
        $data = $this->scraperService->getMergedData();
        $progressBar = new ProgressBar($output);
        $progressBar->setMaxSteps(count($data));
        $progressBar->start();

        foreach ($data as $item) {
            $seller = $this->sellerRepository->findOneBy(['name' => $item->getSeller()]);
            $registeredProduct = $this->productRepository->findOneBy(['name' => $item->getName()]);

            if (!$registeredProduct) {
                $product = new Product(
                    $item->getBrand(),
                    $item->getName(),
                    $item->getFormat(),
                    $item->getPoses(),
                    $item->getSensibility()
                );

                $product->setCreatedAt(new DateTimeImmutable());
                $product->addSeller($seller);

                $price = new Price(
                    $item->getPrice(),
                    'EUR',
                    $product,
                    $seller,
                    $item->getIsAvailable(),
                    $item->getProductUrl(),
                );

                $this->em->persist($product);
                $this->em->persist($price);
            } else {

                $registeredPrice = $this->priceRepository->findOneBy([
                    'seller' => $seller,
                    'product' => $registeredProduct
                ]);

                $registeredPrice->setPreviousPrice($registeredPrice->getCurrentPrice())
                    ->setCurrentPrice($item->getPrice())
                    ->setIsAvailable($item->getIsAvailable());

                $registeredProduct->setUpdatedAt(new DateTimeImmutable());

                $this->em->persist($registeredProduct);
                $this->em->persist($registeredPrice);
            }



            $progressBar->advance();
        }
        $this->em->flush();

        $progressBar->finish();
        $io->writeln(' - Completed !');
        $io->success('Data fetched successfully !');

        return Command::SUCCESS;
    }
}
