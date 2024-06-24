<?php

namespace App\Tests\Controller;

use App\Entity\Price;
use Doctrine\Persistence\ObjectManager;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ProductControllerTest extends WebTestCase
{
    private ?ObjectManager $entityManager;
    private KernelBrowser $client;
    
    /**
     * @return void
     */
    protected function setUp(): void
    {
        $this->client = static::createClient();
        $kernel = self::bootKernel(); 

        $this->entityManager = $kernel->getContainer()
            ->get('doctrine')
            ->getManager();
    }
    
    /**
     * @return void
     */
    public function testMainPageAvailable(): void
    {   
        $this->client->request('GET', '/');
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Analog Film Finder');
    }

    /**
     * @return void
     */
    public function testPriceSubpageAvailable(): void
    {
        $priceId = $this->entityManager
            ->getRepository(Price::class)
            ->findOneBy([])->getProduct()->getId();
        
        $this->client->request('GET', '/item/' . $priceId);

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h2', 'ADOX CMS 20 II PRO');
    }
}
