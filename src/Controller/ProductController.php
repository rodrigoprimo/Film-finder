<?php

namespace App\Controller;

use App\Dto\FilterDto;
use App\Entity\Product;
use App\Form\SearchType;
use App\Manager\ProductManager;
use Symfony\UX\Turbo\TurboBundle;
use App\Repository\PriceRepository;
use App\Service\PriceService;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class ProductController extends AbstractController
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


    #[Route('/item/{stock}', name: 'app_item_details')]
    public function showItemDetails(
        Product $stock,
        Request $request,
        PriceService $priceService
    ): Response {
        $stockName = $stock->getFullName();
        $prices = $priceService->getStockByFormat($stock->getId());

        $request->setRequestFormat(TurboBundle::STREAM_FORMAT);
        return $this->render('component/_details.stream.html.twig', [
            'stockName' => $stockName,
            'prices' => $prices
        ]);
    }
}
