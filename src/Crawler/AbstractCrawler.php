<?php

namespace App\Crawler;

use Closure;
use App\Entity\RawProduct;
use App\Repository\SellerRepository;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\BrowserKit\HttpBrowser;

abstract class AbstractCrawler
{
    protected string $url;
    protected Crawler $crawler;

    /**
     * @param  HttpBrowser      $client
     * @param  SellerRepository $sellerRepository
     */
    public function __construct(
        protected HttpBrowser $client,
        protected SellerRepository $sellerRepository
    ) {
    }

    /**
     * @return Crawler
     */
    abstract protected function filterHtml(): Crawler;

    /**
     * @param  mixed      $node
     * @param  mixed      $url
     * @return RawProduct
     */
    abstract protected function parseHtml($node, $url): RawProduct;

    /**
     * @param  integer $page
     * @return array
     */
    protected function parseStorePage(int $page = 1): array
    {
        $this->crawler = $this->client->request('GET', $this->url . '?page=' . $page);
        $callback = Closure::fromCallable('static::parseHtml');
        return $this->filterHtml()->each($callback); // Datas pour une page. 
    }

    /**
     * @return array
     */
    public function fetchData(): array
    {
        $pageCount = 1;
        $data = [];
        while ($this->parseStorePage($pageCount)) {
            $pageItems = $this->parseStorePage($pageCount);
            foreach ($pageItems as $item) {
                $data[] = $item;
            }
            $pageCount++;
        }
        return $data;
    }
}
