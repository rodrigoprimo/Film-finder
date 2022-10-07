<?php

namespace App\Controller;

use Goutte\Client;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Service\ScraperService;

class DefaultController extends AbstractController
{

    #[Route('/', name: 'app_index')]
    public function index(
        ScraperService $scraperService
    ): Response
    {
       $productData = $scraperService->NationPhotoScraper();

        return $this->render('/default/index.html.twig', array(
            'productData' => $productData
        ));
    }
}
