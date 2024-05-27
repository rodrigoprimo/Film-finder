<?php

namespace App\Crawler;

use Closure;
use App\Entity\RawProduct;
use App\Repository\SellerRepository;
use Symfony\Component\DomCrawler\Crawler;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\BrowserKit\HttpBrowser;
use Doctrine\Common\Collections\ArrayCollection;

abstract class AbstractCrawler
{
    protected string $url;
    protected Crawler $crawler;

    public function __construct(
        protected HttpBrowser $client,
        protected SellerRepository $sellerRepository
    ) {
    }

    abstract protected function filterHtml(): Crawler;

    abstract protected function parseHtml($node, $url): RawProduct;

    protected function parseStorePage(int $page = 1): array
    {
        $this->crawler = $this->client->request('GET', $this->url . '?page=' . $page);
        $callback = Closure::fromCallable('static::parseHtml');
        return $this->filterHtml()->each($callback); // Datas pour une page. 
    }

    public function fetchData(): Collection
    {
        $pageCount = 1;
        $data = new ArrayCollection();
        while ($this->parseStorePage($pageCount)) {
            $data->add($this->parseStorePage($pageCount));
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
