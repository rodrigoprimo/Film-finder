<?php

namespace App\Command;

use App\Crawler\LaboArgentiqueCrawler;
use App\Crawler\NationPhotoCrawler;
use App\Repository\ProductRepository;
use App\Repository\RawProductRepository;
use App\Service\DataExtractionService;
use App\Service\PriceService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'fetch:filmdata',
    description: 'Fetch film data in database',
)]
class FetchFilmDataCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
        private RawProductRepository $rawProductRepository,
        private PriceService $priceService,
        private LaboArgentiqueCrawler $laboArgentiqueCrawler,
        private NationPhotoCrawler $nationPhotoCrawler,
        private DataExtractionService $dataExtractionService,
        private ProductRepository $productRepository
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('source', 's', InputOption::VALUE_REQUIRED, 'Source to fetch data from', 'all');
    }

    /**
     * @return integer
     * @param  InputInterface  $input
     * @param  OutputInterface $output
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $selectedSource = $input->getOption('source');

        /*  @phpstan-ignore-next-line */
        $sourceLabel = match ($selectedSource) {
            'nationphoto' => 'Nation Photo',
            'laboargentique' => 'Labo Argentique',
            'all' => 'all sources'
        };

        $io->writeln('Fetching data from ' . $sourceLabel . ' ...');
        $progressBar = new ProgressBar($output);

        $data = [];
        if ($selectedSource === 'nationphoto' || $selectedSource === 'all') {
           // $data = array_merge($data, $this->nationPhotoCrawler->fetchData());
        }

        if ($selectedSource === 'laboargentique' || $selectedSource === 'all') {
           // $data = array_merge($data, $this->laboArgentiqueCrawler->fetchData());
        }

        $progressBar->setMaxSteps($progressBar->getMaxSteps() + count($data));
        $progressBar->start();
        foreach ($data as $item) {
            $this->rawProductRepository->save($item);
            $progressBar->advance();
        }

        $data = $this->rawProductRepository->findAll();
        foreach ($data as $item) {
           $this->priceService->createAndSavePrice($item);
        } 

        $this->em->flush();
        $progressBar->finish();
        $io->writeln(' - Completed !');
        $io->success('Data fetched successfully !');
        return Command::SUCCESS;
    }
}
