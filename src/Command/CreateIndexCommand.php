<?php

namespace App\Command;

use TeamTNT\TNTSearch\TNTSearch;
use App\Repository\ProductRepository;
use TeamTNT\TNTSearch\Stemmer\PorterStemmer;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

#[AsCommand(
    name: 'app:create-index',
    description: 'Create TNTSearch index and run indexation.',
)]
class CreateIndexCommand extends Command
{
    public function __construct(
        private ProductRepository $productRepository,
        private ParameterBagInterface $parameters
    ) {
        parent::__construct();
    }
    
    protected function configure(): void
    {
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $tnt = new TNTSearch();
        $tnt->loadConfig($this->parameters->get('TNTSearch'));

        $indexer = $tnt->createIndex('analog_finder.index');
        $stemmer = new PorterStemmer();
        $tnt->setStemmer($stemmer);
        $indexer->query('SELECT id, name, format, brand FROM product;');
        $indexer->run();

        return Command::SUCCESS;
    }
}
