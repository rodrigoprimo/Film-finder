<?php

namespace App\Command;

use App\Service\ScraperService;
use App\Service\ProductService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'fetch:filmdata',
    description: 'Fetch all film data in database',
)]
class FetchFilmDataCommand extends Command
{
    /**
     * @var EntityManagerInterface
     */
    private EntityManagerInterface $em;

    /**
     * @var ScraperService
     */
    private ScraperService $scraperService;

    /**
     * @var ProductService
     */
    private ProductService $productService;

    /**
     * @param  EntityManagerInterface $em
     * @param  ScraperService         $scraperService
     * @param  ProductService         $productService
     */
    public function __construct(
        EntityManagerInterface $em,
        ScraperService $scraperService,
        ProductService $productService
    ) {
        parent::__construct();
        $this->em = $em;
        $this->scraperService = $scraperService;
        $this->productService = $productService;
    }

    protected function configure(): void
    {
    }

    /**
     * @return integer
     * @param  InputInterface  $input
     * @param  OutputInterface $output
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $dataNation = $this->scraperService->getNationPhotoData();
        $dataLabo = $this->scraperService->getLaboArgentiqueData();
        $progressBar = new ProgressBar($output);
        // $progressBar->setMaxSteps(count($data));
        $progressBar->start();

        //if ($dataNation) {
            $this->productService->mergeAndRemoveDuplicateReferences($dataNation);
            foreach ($dataNation as $item) {
                $this->productService->createOrUpdate($item);
                $progressBar->advance();
            }
            $this->em->flush();
       // }

       // if ($dataLabo) {
            $this->productService->mergeAndRemoveDuplicateReferences($dataLabo);
            foreach ($dataLabo as $item) {
                $this->productService->createOrUpdate($item);
                $progressBar->advance();
            }
            $this->em->flush();
        //}
        $progressBar->finish();
        $io->writeln(' - Completed !');
        $io->success('Data fetched successfully !');
        return Command::SUCCESS;
    }
}
