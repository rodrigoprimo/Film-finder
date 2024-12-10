<?php

namespace App\Controller;

use App\Model\FilterModel;
use App\Entity\Product;
use App\Form\SearchType;
use App\Repository\ProductRepository;
use Symfony\UX\Turbo\TurboBundle;
use App\Service\PriceService;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class SearchController extends AbstractController
{
    #[Route('/', name: 'app_index')]
    public function index(
        ProductRepository $productRepository,
        PaginatorInterface $paginator,
        Request $request
    ): Response {
        $filter = new FilterModel();
        $form = $this->createForm(SearchType::class, $filter);
        $form->handleRequest($request);

        $filter->sort = $request->query->get('sort') ?? 'name';
        $filter->direction = $request->query->get('direction') ?? 'ASC';

        $products = array_filter($productRepository->findWithFilters($filter)->toArray(), function($n){
            return $n->getPrices()->count();
        });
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


    #[Route('/item/{stock}', name: 'app_item_details')]
    public function showItemDetails(
        Product $stock,
        Request $request,
        PriceService $priceService
    ): Response {
        $stockName = $stock->getFullName();
        $prices = $priceService->sortStockByFormat($stock->getId());

        $request->setRequestFormat(TurboBundle::STREAM_FORMAT);
        return $this->render('component/_details.stream.html.twig', [
            'stockName' => $stockName,
            'prices' => $prices
        ]);
    }

    
}
