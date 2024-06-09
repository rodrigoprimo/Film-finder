<?php

namespace App\Crawler;

use Closure;
use App\Entity\Seller;
use App\Entity\RawProduct;
use App\Repository\SellerRepository;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\BrowserKit\HttpBrowser;

abstract class AbstractCrawler
{
    protected string $url;
    protected Crawler $crawler;
    protected string $sellerName;

    /**
     * @param  SellerRepository $sellerRepository
     */
    public function __construct(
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
     * @return array<Rawproduct>
     */
    protected function parseStorePage(int $page = 1): array
    {
        $client = new HttpBrowser();
        $this->crawler = $client->request('GET', $this->url . '?page=' . $page);
        $callback = Closure::fromCallable('static::parseHtml');
        return $this->filterHtml()->each($callback); // Datas pour une page.
    }

    /**
     * @return Seller
     */
    protected function getSeller(): Seller
    {
        return $this->sellerRepository->findOneBy(['name' => $this->sellerName]);
    }

    /**
     * @return array<RawProduct>
     */
    public function fetchData(): array
    {
        $pageCount = 1;
        $data = [];
        while (self::parseStorePage($pageCount)) {
            $pageItems = $this->parseStorePage($pageCount);
            foreach ($pageItems as $item) {
                $data[] = $item;
            }
            $pageCount++;
        }
        return $data;
    }

    /**
     * @return string
     */
    public static function getNamespace(): string
    {
        return __NAMESPACE__;
    }
}
