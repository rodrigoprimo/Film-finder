<?php

namespace App\Form;

use App\Model\FilterModel;
use App\Repository\BrandRepository;
use App\Repository\FormatRepository;
use Symfony\Component\Form\AbstractType;
use App\Repository\SensibilityRepository;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class SearchType extends AbstractType
{
    /**
     * @param  SensibilityRepository $sensibilityRepository
     * @param  BrandRepository       $brandRepository
     * @param  FormatRepository      $formatRepository
     */
    public function __construct(
        private SensibilityRepository $sensibilityRepository,
        private BrandRepository $brandRepository,
        private FormatRepository $formatRepository
    ) {
    }

    /**
     * @param  FormBuilderInterface $builder
     * @param  array<mixed>        $options
     * @return void
     */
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
                'choices' => $this->sensibilityRepository->findAll(),
                'row_attr' => array(
                    'class' => 'mb-1'
                )
            ))
            ->add('format', ChoiceType::class, array(
                'placeholder' => 'All',
                'required' => false,
                'choices' => $this->formatRepository->findAll(),
                'row_attr' => array(
                    'class' => 'mb-1'
                )
            ))
            ->add(
                'brand',
                ChoiceType::class,
                array(
                    'required' => false,
                    'choices' => $this->brandRepository->findAll(),
                    'placeholder' => 'All',
                    'row_attr' => array(
                        'class' => 'mb-1'
                    )
                ),
            );
    }

    /**
     * @param  OptionsResolver $resolver
     * @return void
     */
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => FilterModel::class,
            'method' => 'GET',
            'csrf_protection' => false,
            'allow_extra_fields' => true
        ]);
    }

    /**
     * @return string
     */
    public function getBlockPrefix(): string
    {
        return '';
    }
}
