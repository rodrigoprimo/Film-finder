<?php

namespace App\Controller;

use App\Form\SearchType;
use App\Repository\ProductRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class DefaultController extends AbstractController
{
    #[Route('/', name: 'app_index')]
    public function index(
        ProductRepository $productRepository,
        PaginatorInterface $paginator,
        Request $request
    ): Response 
    {
       $products = $productRepository->findAll();
      
       $form =$this->createForm(SearchType::class);

       $pagination = $paginator->paginate(
        $products,
        $request->query->getInt('page', 1),
        50
    );

        return $this->render('/default/index.html.twig', array(
            'form' => $form->createView(),
            'pagination' => $pagination
        ));
    }
}
