<?php
declare(strict_types=1);

namespace App\Form\Admin;

use App\Dto\Requests\Admin\ShopAddProductRequest;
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
 * Базовая форма запроса Shop.addProduct()
 */
class ShopAddProductForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        parent::buildForm($builder, $options);

        $builder
            ->add('productName', TextType::class, [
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
            ->add('price', TextType::class, [
                'required' => true,
                'constraints' => [
                    new NotBlank([])
                ],
            ])
            ->add('productImage1', TextType::class)
            ->add('productImage2', TextType::class)
            ->add('productImage3', TextType::class)
            ->add('productId', HiddenType::class)
            ->add('brandId', IntegerType::class)
            ->add('discountPercent', IntegerType::class)
            ->add('sku', TextType::class)
            ->add('categoryId', IntegerType::class)
            ->add('productId', IntegerType::class)
            ->add('metaTitle', TextType::class)
            ->add('metaDescription', TextType::class)
            ->add('description', TextType::class)
            ->add('composition', TextType::class)
            ->add('effect', TextType::class)
            ->add('texture', TextType::class)
            ->add('methodOfApplying', TextType::class)
            ->add('result', TextType::class)
            ->add('isActive', CheckboxType::class)
            ->add('availableForPurchase', CheckboxType::class)
            ->add('tags', CollectionType::class, [
                'entry_type' => IntegerType::class,
                'allow_add' => true
            ])
            ->add('product_properties', CollectionType::class, [
                'entry_type' => TextType::class,
                'allow_add' => true
            ])
            ->add('oldPrice', IntegerType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
                                   'data_class'        => ShopAddProductRequest::class,
                                   'csrf_protection'   => false,
                                   'allow_extra_fields' => true,
                               ]);
    }
}
