<?php

namespace App\Tests\Crawler;

use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class CrawlerTest extends WebTestCase
{
    private HttpClientInterface $client;
    private ParameterBagInterface $parameterBag;

    /**
     * @return void
     */
    protected function setUp(): void
    {

        self::bootKernel();
        $container = static::getContainer();
        $this->parameterBag = $container->get('parameter_bag');
        $this->client =  $container->get('http_client');
    }

    public function testSellerLaboArgentiqueIsReachable(): void
    {
        $sourceUrl = $this->parameterBag->get('labo_argentique_url');
        $response = $this->client->request('GET', $sourceUrl);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertStringContainsString(
            'PELLICULE PHOTO',
            $response->getContent()
        );
    }

    public function testSellerNationPhotoIsReachable(): void
    {
        $sourceUrl = $this->parameterBag->get('nation_photo_url');
        $response = $this->client->request('GET', $sourceUrl);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertStringContainsString(
            'FILMS 135',
            $response->getContent()
        );
    }
}
