<?php

namespace App\Test\Controller;

use App\Entity\Price;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class PriceControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $manager;
    private EntityRepository $repository;
    private string $path = '/price/';

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->manager = static::getContainer()->get('doctrine')->getManager();
        $this->repository = $this->manager->getRepository(Price::class);

        foreach ($this->repository->findAll() as $object) {
            $this->manager->remove($object);
        }

        $this->manager->flush();
    }

    public function testIndex(): void
    {
        $crawler = $this->client->request('GET', $this->path);

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Price index');

        // Use the $crawler to perform additional assertions e.g.
        // self::assertSame('Some text on the page', $crawler->filter('.p')->first());
    }

    public function testNew(): void
    {
        $this->markTestIncomplete();
        $this->client->request('GET', sprintf('%snew', $this->path));

        self::assertResponseStatusCodeSame(200);

        $this->client->submitForm('Save', [
            'price[currentPrice]' => 'Testing',
            'price[currency]' => 'Testing',
            'price[isAvailable]' => 'Testing',
            'price[productUrl]' => 'Testing',
            'price[label]' => 'Testing',
            'price[quantity]' => 'Testing',
            'price[spool]' => 'Testing',
            'price[spoolLength]' => 'Testing',
            'price[format]' => 'Testing',
            'price[poses]' => 'Testing',
            'price[product]' => 'Testing',
            'price[seller]' => 'Testing',
        ]);

        self::assertResponseRedirects($this->path);

        self::assertSame(1, $this->repository->count([]));
    }

    public function testShow(): void
    {
        $this->markTestIncomplete();
        $fixture = new Price();
        $fixture->setCurrentPrice('My Title');
        $fixture->setCurrency('My Title');
        $fixture->setIsAvailable('My Title');
        $fixture->setProductUrl('My Title');
        $fixture->setLabel('My Title');
        $fixture->setQuantity('My Title');
        $fixture->setSpool('My Title');
        $fixture->setSpoolLength('My Title');
        $fixture->setFormat('My Title');
        $fixture->setPoses('My Title');
        $fixture->setProduct('My Title');
        $fixture->setSeller('My Title');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Price');

        // Use assertions to check that the properties are properly displayed.
    }

    public function testEdit(): void
    {
        $this->markTestIncomplete();
        $fixture = new Price();
        $fixture->setCurrentPrice('Value');
        $fixture->setCurrency('Value');
        $fixture->setIsAvailable('Value');
        $fixture->setProductUrl('Value');
        $fixture->setLabel('Value');
        $fixture->setQuantity('Value');
        $fixture->setSpool('Value');
        $fixture->setSpoolLength('Value');
        $fixture->setFormat('Value');
        $fixture->setPoses('Value');
        $fixture->setProduct('Value');
        $fixture->setSeller('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s/edit', $this->path, $fixture->getId()));

        $this->client->submitForm('Update', [
            'price[currentPrice]' => 'Something New',
            'price[currency]' => 'Something New',
            'price[isAvailable]' => 'Something New',
            'price[productUrl]' => 'Something New',
            'price[label]' => 'Something New',
            'price[quantity]' => 'Something New',
            'price[spool]' => 'Something New',
            'price[spoolLength]' => 'Something New',
            'price[format]' => 'Something New',
            'price[poses]' => 'Something New',
            'price[product]' => 'Something New',
            'price[seller]' => 'Something New',
        ]);

        self::assertResponseRedirects('/price/');

        $fixture = $this->repository->findAll();

        self::assertSame('Something New', $fixture[0]->getCurrentPrice());
        self::assertSame('Something New', $fixture[0]->getCurrency());
        self::assertSame('Something New', $fixture[0]->getIsAvailable());
        self::assertSame('Something New', $fixture[0]->getProductUrl());
        self::assertSame('Something New', $fixture[0]->getLabel());
        self::assertSame('Something New', $fixture[0]->getQuantity());
        self::assertSame('Something New', $fixture[0]->getSpool());
        self::assertSame('Something New', $fixture[0]->getSpoolLength());
        self::assertSame('Something New', $fixture[0]->getFormat());
        self::assertSame('Something New', $fixture[0]->getPoses());
        self::assertSame('Something New', $fixture[0]->getProduct());
        self::assertSame('Something New', $fixture[0]->getSeller());
    }

    public function testRemove(): void
    {
        $this->markTestIncomplete();
        $fixture = new Price();
        $fixture->setCurrentPrice('Value');
        $fixture->setCurrency('Value');
        $fixture->setIsAvailable('Value');
        $fixture->setProductUrl('Value');
        $fixture->setLabel('Value');
        $fixture->setQuantity('Value');
        $fixture->setSpool('Value');
        $fixture->setSpoolLength('Value');
        $fixture->setFormat('Value');
        $fixture->setPoses('Value');
        $fixture->setProduct('Value');
        $fixture->setSeller('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));
        $this->client->submitForm('Delete');

        self::assertResponseRedirects('/price/');
        self::assertSame(0, $this->repository->count([]));
    }
}
