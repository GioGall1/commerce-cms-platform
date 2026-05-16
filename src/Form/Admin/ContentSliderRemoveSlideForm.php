<?php
declare(strict_types=1);

namespace App\Form\Admin;

use App\Dto\Requests\Admin\ContentSliderRemoveSlideRequest;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Базовая форма запроса Shop.addProduct()
 */
class ContentSliderRemoveSlideForm extends AbstractType
{

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        parent::buildForm($builder, $options);

        $builder
            ->add('slideId', IntegerType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'        => ContentSliderRemoveSlideRequest::class,
            'csrf_protection'   => false,
        ]);
    }
}
