<?php

namespace App\Crawler;

use App\Repository\SellerRepository;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\BrowserKit\HttpBrowser;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Contracts\HttpClient\HttpClientInterface;

abstract class AbstractCrawler
{

    protected string $sellerUrl;

    public function __construct(protected HttpBrowser $client,
    protected SellerRepository $sellerRepository)
    {
    }

    abstract protected function fetchStorePage(int $page = 1): array;

    public function getData(): Collection
    {

        $pageCount = 1;
        $data = new ArrayCollection();
        while ($this->fetchStorePage($pageCount)) {

            $data->add($this->fetchStorePage($pageCount));
            $pageCount++;
        }
        return $this->mergeData($data);

    }


    protected function mergeData(Collection $data): Collection
    {
        $mergedData = new ArrayCollection();
        foreach ($data as $page) {
            foreach ($page as $item) {
                $mergedData->add($item);
            }
        }
        return $mergedData;
    }
}
