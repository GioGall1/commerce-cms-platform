<?php
declare(strict_types=1);

namespace App\Form\Admin;

use App\Dto\Requests\Admin\ShopSaveProductPropertyRequest;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

/**
 * Базовая форма запроса Shop.addBrand()
 */
class ShopSaveProductPropertyForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        parent::buildForm($builder, $options);

        $builder
            ->add('name', TextType::class, [
                'required'    => true,
                'constraints' => [
                    new NotBlank([])
                ],
            ])
            ->add('productPropertyId', HiddenType::class)
            ->add('isActive', CheckboxType::class)

            ->add('categoryIds', CollectionType::class, [
                'entry_type' => IntegerType::class,
                'allow_add' => true
            ])

        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'      => ShopSaveProductPropertyRequest::class,
            'csrf_protection' => false,
        ]);
    }
}
