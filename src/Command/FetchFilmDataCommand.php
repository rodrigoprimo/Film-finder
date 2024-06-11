<?php

namespace App\Command;

use App\Entity\Seller;
use App\Service\PriceService;
use App\Crawler\AbstractCrawler;
use App\Repository\SellerRepository;
use App\Repository\RawProductRepository;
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
    /**
     * @param  EntityManagerInterface $em
     * @param  SellerRepository       $sellerRepository
     * @param  RawProductRepository   $rawProductRepository
     * @param  PriceService           $priceService
     */
    public function __construct(
        private EntityManagerInterface $em,
        private SellerRepository $sellerRepository,
        private RawProductRepository $rawProductRepository,
        private PriceService $priceService,
    ) {
        parent::__construct();
    }

    /**
     * @return void
     */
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
        $sourceMapping = $selectedSource == 'all'
        ? $this->sellerRepository->findAll()
         : $this->sellerRepository->findByName($sourceLabel);

        $data = [];
        foreach ($sourceMapping as $source) {
            $crawler = $this->buildCrawler($source);
            $data = array_merge($data, $crawler ? $crawler->fetchData() : []);
        }

        $progressBar->setMaxSteps($progressBar->getMaxSteps() + count($data));
        $progressBar->start();
        $progressBar->clear();
        foreach ($data as $item) {
            $this->rawProductRepository->save($item);
            $this->priceService->createAndSavePrice($item);
            $progressBar->advance();
        }

        $this->em->flush();
        $progressBar->finish();
        $io->writeln(' - Completed !');
        $io->success('Data fetched successfully ! 📸 🚀');
        return Command::SUCCESS;
    }

     /**
      * @param  Seller $seller
      * @return AbstractCrawler|null
      */
    private function buildCrawler(Seller $seller): ?AbstractCrawler
    {
        $crawlerClass = str_replace(' ', '', $seller->getName());
        $crawlerFullClassName = AbstractCrawler::getNamespace() . '\\' . $crawlerClass . 'Crawler';

        return class_exists($crawlerFullClassName) ? new $crawlerFullClassName($this->sellerRepository) : null;
    }
}
