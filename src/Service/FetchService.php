<?php

namespace App\Service;

use App\Repository\SellerRepository;
use App\Repository\RawProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class FetchService {

    public function __construct(
        private ParameterBagInterface $parameters,
        private EntityManagerInterface $em,
        private DenormalizerInterface $denormalizer,
        private RawProductRepository $rawProductRepository,
        private SellerRepository $sellerRepository,
        private SerializerInterface $serializer,
        
    ) {
    }
}

