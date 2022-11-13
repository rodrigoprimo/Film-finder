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
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\UX\Turbo\TurboBundle;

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
        $limit = 10;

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

   /* #[Route('/item', name: 'app_item')]
    public function showItem(
        ProductManager $productManager,
        PaginatorInterface $paginator,
        DenormalizerInterface $denormalizerInterface,
        Request $request
        ){

            $query = $request->query->all();
            $dto = $denormalizerInterface->denormalize($query, FilterDto::class);
           
            $dto->sort = $request->query->get('sort') ?? 'name';
            $dto->direction = $request->query->get('direction') ?? 'ASC';
       
            $products = $productManager->findWithFilters($dto);
            $limit = 10;
    
            $pagination = $paginator->paginate(
                $products,
                $request->query->getInt('page', 1),
                $limit
            );

        $request->setRequestFormat(TurboBundle::STREAM_FORMAT);
        return $this->render('component/_item_table.html.twig', array(
            'pagination' => $pagination
           
        ));
    }*/

    #[Route('/item/{id}', name: 'app_item_details')]
    public function showItemDetails(
        $id = 1,
        ProductManager $productManager,
        Request $request){

        $item = $productManager->findOneById($id);

        return $this->render('component/_details.html.twig', array(
            'item' => $item
        ));
    }
}
