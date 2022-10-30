<?php

namespace App\Form;

use App\Entity\Product;
use App\Enum\BrandEnum;
use App\Enum\FormatEnum;
use App\Enum\SensibilityEnum;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class SearchType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class)
            ->add('isAvailable', ChoiceType::class, array(
                'choices' => array(
                    'true' => true,
                    'false' => false
                )
            ))
            ->add('sensibility', ChoiceType::class, array(
                'choices' => SensibilityEnum::getAllChoices()
            ))
            ->add('format', ChoiceType::class, array(
                'choices' => FormatEnum::getAllChoices()
            ))
            ->add(
                'brand',
                ChoiceType::class,
                array(
                    'choices' => BrandEnum::getAllChoices()
                ),
            );
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Product::class,
        ]);
    }
}
