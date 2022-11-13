<?php

namespace App\Controller;

use App\Dto\FilterDto;
use App\Form\SearchType;

use App\Manager\ProductManager;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class DefaultController extends AbstractController
{
    #[Route('/', name: 'app_index')]
    public function index(
        ProductManager $productManager,
        PaginatorInterface $paginator,
        Request $request
    ): Response {
        $dto = new FilterDto();
        $form = $this->createForm(SearchType::class, $dto);
        $form->handleRequest($request);

        $dto->sort = $request->query->get('sort') ?? 'name';
        $dto->direction = $request->query->get('direction') ?? 'ASC';

        $products = $productManager->findWithFilters($dto);
        $limit = 25;

        $pagination = $paginator->paginate(
            $products,
            $request->query->getInt('page', 1),
            $limit
        );

        return $this->render('/default/index.html.twig', array(
            'form' => $form->createView(),
            'pagination' => $pagination
        ));
    }

    
    #[Route('/template', name: 'app_template')]
    public function templateTest(){
        return $this->render('/tables/basic-table.html.twig');
    }
}
