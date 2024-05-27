<?php

namespace App\Command;

use App\Crawler\LaboArgentiqueCrawler;
use App\Crawler\NationPhotoCrawler;
use App\Entity\Price;
use App\Service\ProductService;
use App\Repository\PriceRepository;
use App\Repository\SellerRepository;
use App\Repository\ProductRepository;
use App\Service\DataExtractionService;
use App\Service\FetchService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use TeamTNT\TNTSearch\TNTSearch;

#[AsCommand(
    name: 'fetch:filmdata',
    description: 'Fetch film data in database',
)]
class FetchFilmDataCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
        private DataExtractionService $dataExtractionService,
        private FetchService $fetchService,
        private ProductService $productService,
        private ProductRepository $productRepository,
        private PriceRepository $priceRepository,
        private SellerRepository $sellerRepository,
        private DenormalizerInterface $denormalizer,
        private ParameterBagInterface $parameters,
        private LaboArgentiqueCrawler $laboArgentiqueCrawler,
        private NationPhotoCrawler $nationPhotoCrawler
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
            dd($this->nationPhotoCrawler->fetchData());
            $data = array_merge($data, $this->fetchService->getStaticData('Nation Photo')->toArray());
        }

        if ($selectedSource === 'laboargentique' || $selectedSource === 'all') {
            $data = array_merge($data, $this->fetchService->getStaticData('Labo Argentique')->toArray());
        }

        $tnt = new TNTSearch();
        $tnt->loadConfig($this->parameters->get('TNTSearch'));
        $tnt->selectIndex("analog_finder.index");

        $results = [];
        $resultsDebug = [];
        foreach ($data as $item) {
            $price = $this->denormalizer->denormalize($item, Price::class);
            $price->setSeller($this->sellerRepository->findOneByName($item['seller']));
            $stock = $this->dataExtractionService->extractValues($item['name']);

            if (count($this->productRepository->findBy(['brand' => $stock->getBrand()])) > 0) {
                $match = $tnt->search(strtolower($price->getLabel()), 5);
                if (!empty($match) && !empty($match['ids'])) {
                    $product = $this->productRepository->findOneById($match['ids'][0]);
                    $price->setProduct($product)
                        ->setFormat($stock->getFormat())
                        ->setPoses($stock->getPoses())
                        ->setQuantity($stock->getQuantity())
                        ->setSpool($stock->getSpool())
                        ->setSpoolLength($stock->getSpoolLength());
                    
                    $resultsDebug[] = [
                        'stock' =>  $product->getBrand() . ' ' . $product->getName(),
                        'score' => $match['docScores'][$product->getId()]
                    ];
                }
            }
            $results[] = $price;
        }

        $this->addFromSource($results, $progressBar);

        $progressBar->finish();
        $io->writeln(' - Completed !');
        $io->success('Data fetched successfully !');
        return Command::SUCCESS;
    }

    private function addFromSource(array $data, ProgressBar $progressBar): void
    {
        $progressBar->setMaxSteps($progressBar->getMaxSteps() + count($data));
        $progressBar->start();
        foreach ($data as $item) {
            //$this->productService->createOrUpdate($this->productTransformer->transform($item));
            $this->priceRepository->save($item);
            $progressBar->advance();
        }
        $this->em->flush();
    }
}
