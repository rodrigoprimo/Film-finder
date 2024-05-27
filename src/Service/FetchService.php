<?php

namespace App\Service;

use App\Entity\Price;
use App\Entity\RawProduct;
use App\Helper\StringHelper;
use App\Repository\SellerRepository;
use App\Repository\RawProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\BrowserKit\HttpBrowser;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class FetchService {

     /**
     * @var Collection|null
     */
    private ?Collection $mergedData;

    public function __construct(
        private ParameterBagInterface $parameters,
        private EntityManagerInterface $em,
        private DenormalizerInterface $denormalizer,
        private RawProductRepository $rawProductRepository,
        private SellerRepository $sellerRepository,
        private SerializerInterface $serializer,
        
    ) {
        $this->mergedData = new ArrayCollection();
    }

  

    /**
     * @param  string     $seller
     * @return Collection
     */
    public function getStaticData(string $seller): Collection
    {
        $data = $this->rawProductRepository->findBy(['seller' => $seller]);
        $splittedData = new ArrayCollection();;
        foreach ($data as $item) {
            $splittedData->add($this->serializer->normalize($item));
        }
        return $splittedData;
    }
}

