<?php

namespace App\Command;

use App\DataTransformer\ProductToDtoTransformer;
use App\Repository\ProductRepository;
use Fuse\Fuse;
use App\Service\ProductService;
use App\Service\ScraperService;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Common\Collections\Collection;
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
     * @param  ScraperService         $scraperService
     * @param  ProductService         $productService
     */
    public function __construct(
        private EntityManagerInterface $em,
        private ScraperService $scraperService,
        private ProductService $productService,
        private ProductRepository $productRepository,
        private ProductToDtoTransformer $productTransformer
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

        if ($selectedSource === 'nationphoto' || $selectedSource === 'all') {
            //$data = $this->scraperService->getNationPhotoData();
            $data = $this->scraperService->getStaticData('Nation Photo');
            $this->addFromSource($data, $progressBar);
        }

        if ($selectedSource === 'laboargentique' || $selectedSource === 'all') {
            // $data = $this->scraperService->getLaboArgentiqueData();
            $data = $this->scraperService->getStaticData('Labo Argentique');
            $referenceStock = $this->productRepository->findAllToArray();
            $fuse = new Fuse($referenceStock, [
                'keys' => ['brand', 'name', 'format'],
                'includeScore' => true,
                'threshold' => 1,
                //'minMatchCharLength' => 5

            ]);

       
      
            $results= [];
           // for($i = 0; $i < 10 ; $i++){
            foreach($data as $item){
                $dto = $this->productTransformer->transform($item);
                $splittedItem = $this->scraperService->splitReferences($dto);
    
                if(count($this->productRepository->findBy(['brand' => $splittedItem->getBrand()])) > 0){
                    $match = $fuse->search($splittedItem->getBrand() . ' ' . $splittedItem->getReference() . ' ' . $splittedItem->getSensibility());
                    $results[] = $match[0] ?? [];
                    continue;
                }
                $results[] = [];
            }

           
            dd(array_splice($results, 0, 50));
            //$this->addFromSource($data, $progressBar);
        }

        $progressBar->finish();
        $io->writeln(' - Completed !');
        $io->success('Data fetched successfully !');
        return Command::SUCCESS;
    }

    /**
     * @param  Collection  $data
     * @param  ProgressBar $progressBar
     * @return void
     */
    private function addFromSource(Collection $data, ProgressBar $progressBar): void
    {
        // $this->productService->mergeAndRemoveDuplicateReferences($data);
        $progressBar->setMaxSteps($progressBar->getMaxSteps() + count($data));
        $progressBar->start();
        foreach ($data as $item) {
           // $this->productService->createOrUpdate($item);
            $progressBar->advance();
        }
        $this->em->flush();
    }
}
