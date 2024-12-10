<?php

namespace App\Test\Controller;

use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ProductControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $manager;
    private EntityRepository $repository;
    private string $path = '/product/';

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->manager = static::getContainer()->get('doctrine')->getManager();
        $this->repository = $this->manager->getRepository(Product::class);

        foreach ($this->repository->findAll() as $object) {
            $this->manager->remove($object);
        }

        $this->manager->flush();
    }

    public function testIndex(): void
    {
        $crawler = $this->client->request('GET', $this->path);

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Product index');

        // Use the $crawler to perform additional assertions e.g.
        // self::assertSame('Some text on the page', $crawler->filter('.p')->first());
    }

    public function testNew(): void
    {
        $this->markTestIncomplete();
        $this->client->request('GET', sprintf('%snew', $this->path));

        self::assertResponseStatusCodeSame(200);

        $this->client->submitForm('Save', [
            'product[name]' => 'Testing',
            'product[iso]' => 'Testing',
            'product[format]' => 'Testing',
            'product[process]' => 'Testing',
            'product[poses]' => 'Testing',
            'product[brand]' => 'Testing',
            'product[createdAt]' => 'Testing',
            'product[updatedAt]' => 'Testing',
            'product[base]' => 'Testing',
            'product[origin]' => 'Testing',
            'product[details]' => 'Testing',
            'product[priceHistories]' => 'Testing',
        ]);

        self::assertResponseRedirects($this->path);

        self::assertSame(1, $this->repository->count([]));
    }

    public function testShow(): void
    {
        $this->markTestIncomplete();
        $fixture = new Product();
        $fixture->setName('My Title');
        $fixture->setIso('My Title');
        $fixture->setFormat('My Title');
        $fixture->setProcess('My Title');
        $fixture->setPoses('My Title');
        $fixture->setBrand('My Title');
        $fixture->setCreatedAt('My Title');
        $fixture->setUpdatedAt('My Title');
        $fixture->setBase('My Title');
        $fixture->setOrigin('My Title');
        $fixture->setDetails('My Title');
        $fixture->setPriceHistories('My Title');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Product');

        // Use assertions to check that the properties are properly displayed.
    }

    public function testEdit(): void
    {
        $this->markTestIncomplete();
        $fixture = new Product();
        $fixture->setName('Value');
        $fixture->setIso('Value');
        $fixture->setFormat('Value');
        $fixture->setProcess('Value');
        $fixture->setPoses('Value');
        $fixture->setBrand('Value');
        $fixture->setCreatedAt('Value');
        $fixture->setUpdatedAt('Value');
        $fixture->setBase('Value');
        $fixture->setOrigin('Value');
        $fixture->setDetails('Value');
        $fixture->setPriceHistories('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s/edit', $this->path, $fixture->getId()));

        $this->client->submitForm('Update', [
            'product[name]' => 'Something New',
            'product[iso]' => 'Something New',
            'product[format]' => 'Something New',
            'product[process]' => 'Something New',
            'product[poses]' => 'Something New',
            'product[brand]' => 'Something New',
            'product[createdAt]' => 'Something New',
            'product[updatedAt]' => 'Something New',
            'product[base]' => 'Something New',
            'product[origin]' => 'Something New',
            'product[details]' => 'Something New',
            'product[priceHistories]' => 'Something New',
        ]);

        self::assertResponseRedirects('/product/');

        $fixture = $this->repository->findAll();

        self::assertSame('Something New', $fixture[0]->getName());
        self::assertSame('Something New', $fixture[0]->getIso());
        self::assertSame('Something New', $fixture[0]->getFormat());
        self::assertSame('Something New', $fixture[0]->getProcess());
        self::assertSame('Something New', $fixture[0]->getPoses());
        self::assertSame('Something New', $fixture[0]->getBrand());
        self::assertSame('Something New', $fixture[0]->getCreatedAt());
        self::assertSame('Something New', $fixture[0]->getUpdatedAt());
        self::assertSame('Something New', $fixture[0]->getBase());
        self::assertSame('Something New', $fixture[0]->getOrigin());
        self::assertSame('Something New', $fixture[0]->getDetails());
        self::assertSame('Something New', $fixture[0]->getPriceHistories());
    }

    public function testRemove(): void
    {
        $this->markTestIncomplete();
        $fixture = new Product();
        $fixture->setName('Value');
        $fixture->setIso('Value');
        $fixture->setFormat('Value');
        $fixture->setProcess('Value');
        $fixture->setPoses('Value');
        $fixture->setBrand('Value');
        $fixture->setCreatedAt('Value');
        $fixture->setUpdatedAt('Value');
        $fixture->setBase('Value');
        $fixture->setOrigin('Value');
        $fixture->setDetails('Value');
        $fixture->setPriceHistories('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));
        $this->client->submitForm('Delete');

        self::assertResponseRedirects('/product/');
        self::assertSame(0, $this->repository->count([]));
    }
}
