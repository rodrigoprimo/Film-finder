<?php

namespace App\Crawler\Tool;

use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\BrowserKit\HttpBrowser;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class WikiStockCrawler
{
    /**
     * @param  ParameterBagInterface $parameters
     * @param  HttpBrowser           $client
     */
    public function __construct(
        private ParameterBagInterface $parameters,
        private HttpBrowser $client
    ) {
    }

    /**
     * @return array
     */
    public function fetchReferenceFilmStock(): array
    {
        $crawler = $this->client->request('GET', $this->parameters->get('wiki_filmstock_url'));

        $headers = $this->getTableHeaders($crawler);
        $stockData = $this->getStockData($crawler);
        return $this->buildStockArray($headers, $stockData);
    }

    /**
     * @param  Crawler $crawler
     * @return array
     */
    private function getTableHeaders(Crawler $crawler): array
    {
        return $crawler->filter('.mf-section-1 .wikitable tr')->first()->each(
            function (Crawler $node) {
                return $node->filter('th')->each(function (Crawler $node) {
                    return strtolower($node->text());
                });
            }
        );
    }

    /**
     * @param  Crawler $crawler
     * @return array
     */
    private function getStockData(Crawler $crawler): array
    {
        return $crawler->filter('.wikitable tr')->each(
            function (Crawler $node) {
                return $node->filter('td')->each(function (Crawler $node) {
                    return $node->text();
                });
            }
        );
    }

    /**
     * @param  array $headers
     * @param  array $rawStockData
     * @return array
     */
    private function buildStockArray(array $headers, array $rawStockData): array
    {
        unset($rawStockData[0]);
        foreach ($rawStockData as $stockKey => $stock) {
            foreach ($stock as $key => $value) {
                $stock[$headers[0][$key]] =  $stock[$key];
                unset($stock[$key]);
            }
            $data[] = $stock;
            unset($data[$stockKey]);
        }
        return array_filter($data);
    }
}
