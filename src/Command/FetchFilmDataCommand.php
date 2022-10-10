<?php

namespace App\Command;

use App\Repository\ProductRepository;
use App\Service\ScraperService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'fetch:filmdata',
    description: 'Fetch all film data in database',
)]
class FetchFilmDataCommand extends Command
{
    private ProductRepository $productRepository;

    private EntityManagerInterface $em;

    private ScraperService $scraperService;

    public function __construct(
        ProductRepository $productRepository,
        EntityManagerInterface $em,
        ScraperService $scraperService
        ) {
            parent::__construct();
            $this->productRepository = $productRepository;
            $this->em = $em;
            $this->scraperService= $scraperService;
    }

    protected function configure(): void
    {
      
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $nationPhotoData = $this->scraperService->nationPhotoScraper();

        foreach($nationPhotoData as $product){
          
           
            $product->setBrand('test');
            $this->em->persist($product);
        
        }
        $this->em->flush();
        

        $io->success('Data fetched successfully !');

        return Command::SUCCESS;
    }
}
