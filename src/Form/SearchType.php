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
                'required' => false
            ))
            ->add('isAvailable', ChoiceType::class, array(
                'placeholder' => 'All',
                'required' => false,
                'choices' => array(
                    'true' => true,
                    'false' => false
                )
            ))
            ->add('sensibility', ChoiceType::class, array(
                'placeholder' => 'All',
                'required' => false,
                'choices' => SensibilityEnum::getAllChoices(),
                'attr' => array(
               //     'onchange' => "this.form.submit();"
                )
            ))
            ->add('format', ChoiceType::class, array(
                'placeholder' => 'All',
                'required' => false,
                'choices' => FormatEnum::getAllChoices()
            ))
            ->add(
                'brand',
                ChoiceType::class,
                array(
                    'required' => false,
                    'choices' => BrandEnum::getAllChoices(),
                    'placeholder' => 'All',
                    'attr' => array(
                      //  'onchange' => "this.form.submit();"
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
            'allow_extra_fields' => true,
            'attr' => array(
               // 'data-turbo-frame' => "main_table"
            )
        ]);
    }

    public function getBlockPrefix()
    {
        return '';
    }
}
