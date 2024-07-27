<?php

namespace App\Form;

use App\Entity\Price;
use App\Entity\Product;
use App\Entity\Seller;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PriceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('currentPrice')
            ->add('currency')
            ->add('isAvailable')
            ->add('productUrl')
            ->add('label')
            ->add('quantity')
            ->add('spool')
            ->add('spoolLength')
            ->add('format')
            ->add('poses')
            ->add('product', EntityType::class, [
                'class' => Product::class,
                'choice_label' => 'name',
            ])
            ->add('seller', EntityType::class, [
                'class' => Seller::class,
                'choice_label' => 'name',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Price::class,
        ]);
    }
}
