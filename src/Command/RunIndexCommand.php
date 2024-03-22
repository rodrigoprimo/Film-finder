<?php

namespace App\Command;

use App\Repository\PriceRepository;
use TeamTNT\TNTSearch\TNTSearch;
use TeamTNT\TNTSearch\Stemmer\PorterStemmer;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:run-index',
    description: 'Run TNTSearch indexation',
)]
class RunIndexCommand extends Command
{
    public function __construct(private PriceRepository $priceRepository)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('arg1', InputArgument::OPTIONAL, 'Argument description')
            ->addOption('option1', null, InputOption::VALUE_NONE, 'Option description');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $tnt = new TNTSearch;

        $tnt->loadConfig([
            'driver'    => 'mysql',
            'host'      => '127.0.0.1:3307',
            'database'  => 'analog_finder',
            'username'  => 'root',
            'password'  => 'password',
            'storage'   => './var/tntsearch/',
            'stemmer'   => PorterStemmer::class //optional
        ]);


        $indexer = $tnt->createIndex('analog_finder.index');
        $stemmer = new PorterStemmer();
        $tnt->setStemmer($stemmer);
        $indexer->query('SELECT id, label FROM price;');
        $indexer->setLanguage('french');
        $indexer->run();

        $index = $tnt->getIndex();

        //dd($index);


        $tnt->selectIndex("analog_finder.index");

        $indexIds = $tnt->search("800 T", 50)['ids'];

        $results = [];
        foreach($indexIds as $id){
            $results[] = $this->priceRepository->find($id);
        }

        dd($results);
        return Command::SUCCESS;

    }
}
