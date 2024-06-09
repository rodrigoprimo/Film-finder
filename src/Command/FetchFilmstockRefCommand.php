<?php

namespace App\Command;

use Exception;
use App\Entity\Product;
use App\Crawler\Tool\WikiStockCrawler;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

#[AsCommand(
    name: 'fetch:filmstock-ref',
    description: 'Populate database "product" with currently available filmstocks on the market.',
)]
class FetchFilmstockRefCommand extends Command
{
    /**
     * @param  ProductRepository      $productRepository
     * @param  DenormalizerInterface  $denormalizer
     * @param  EntityManagerInterface $em
     * @param  WikiStockCrawler       $crawler
     */
    public function __construct(
        private ProductRepository $productRepository,
        private DenormalizerInterface $denormalizer,
        private EntityManagerInterface $em,
        private WikiStockCrawler $crawler
    ) {
        parent::__construct();
    }

    /**
     * @param  InputInterface  $input
     * @param  OutputInterface $output
     * @return integer
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $progressBar = new ProgressBar($output);
        $newProductCount = 0;

        $data = $this->crawler->fetchReferenceFilmStock();

        $progressBar->setMaxSteps($progressBar->getMaxSteps() + count($data));
        $progressBar->start();

        try {
            foreach ($data as $item) {
                $product = $this->denormalizer->denormalize($item, Product::class);
                if (
                    empty($this->productRepository->findBy(
                        [
                        'name' => $product->getName(),
                        'brand' => $product->getBrand()
                        ]
                    ))
                ) {
                    $this->em->persist($product);
                    $newProductCount++;
                }
                $progressBar->advance();
            }

            $this->em->flush();
        } catch (Exception $ex) {
            $io->error($ex->getMessage());
            $io->error('Something went wrong while fetching the data ...');
            return Command::FAILURE;
        }

        $progressBar->finish();
        $io->success(
            count($data) . ' available film stocks fetched with success from Wikipedia : '
            . $newProductCount . ' new products saved to database ! 📷 🎞 '
        );
        return Command::SUCCESS;
    }
}
