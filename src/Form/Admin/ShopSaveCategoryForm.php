<?php
declare(strict_types=1);

namespace App\Form\Admin;

use App\Dto\Requests\Admin\ShopSaveProductRequest;
use App\Dto\Requests\Admin\ShopSaveCategoryRequest;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

/**
 * Базовая форма запроса Shop.saveProduct()
 */
class ShopSaveCategoryForm extends AbstractType
{

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        parent::buildForm($builder, $options);

        $builder
            ->add('categoryName', TextType::class, [
                'required' => true,
                'constraints' => [
                    new NotBlank([])
                ],
            ])
            ->add('alias', TextType::class, [
                'required' => true,
                'constraints' => [
                    new NotBlank([])
                ],
            ])
            ->add('categoryId', HiddenType::class)
            ->add('metaTitle', TextType::class)
            ->add('metaDescription', TextType::class)
            ->add('categoryDescription', TextType::class)
            ->add('isPublished', CheckboxType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
                                   'data_class'        => ShopSaveCategoryRequest::class,
                                   'csrf_protection'   => false,
                               ]);
    }
}
