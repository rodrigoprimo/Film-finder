<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class DefaultController extends AbstractController
{
    #[Route('/', name: 'app_index')]
    public function index(
        ProductRepository $productRepository
    ): Response 
    {
       $products = $productRepository->findAll();
       dump($products[0]->getPrices());

        return $this->render('/default/index.html.twig', array(
            'products' => $products
        ));
    }
}
