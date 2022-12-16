<?php

namespace App\Form;

use App\Dto\FilterDto;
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
            ->add('q', TextType::class, array(
                'required' => false,
                'row_attr' => array(
                    'class' => 'mb-1'
                )
            ))
            ->add('isAvailable', ChoiceType::class, array(
                'placeholder' => 'All',
                'required' => false,
                'choices' => array(
                    'true' => true,
                    'false' => false
                ), 'row_attr' => array(
                    'class' => 'mb-1'
                )
            ))
            ->add('sensibility', ChoiceType::class, array(
                'placeholder' => 'All',
                'required' => false,
                'choices' => SensibilityEnum::getAllChoices(),
                'row_attr' => array(
                    'class' => 'mb-1'
                )
            ))
            ->add('format', ChoiceType::class, array(
                'placeholder' => 'All',
                'required' => false,
                'choices' => FormatEnum::getAllChoices(),
                'row_attr' => array(
                    'class' => 'mb-1'
                )
            ))
            ->add(
                'brand',
                ChoiceType::class,
                array(
                    'required' => false,
                    'choices' => BrandEnum::getAllChoices(),
                    'placeholder' => 'All',
                    'row_attr' => array(
                        'class' => 'mb-1'
                    )
                ),
            );
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => FilterDto::class,
            'method' => 'GET',
            'csrf_protection' => false,
            'allow_extra_fields' => true
        ]);
    }

    public function getBlockPrefix()
    {
        return '';
    }
}
