<?php
declare(strict_types=1);

namespace App\Form\Admin;

use App\Dto\Requests\Admin\ShopSaveBrandRequest;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

/**
 * Базовая форма запроса Shop.addBrand()
 */
class ShopAddBrandForm extends AbstractType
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
            ->add('alias', TextType::class, [
                'required'    => true,
                'constraints' => [
                    new NotBlank([])
                ],
            ])
            ->add('brandId', HiddenType::class)
            ->add('meta_title', TextType::class)
            ->add('meta_description', TextType::class)
            ->add('description', TextType::class)
            ->add('logo', FileType::class, [
                'mapped'   => false,
                'required' => false,
            ])
            ->add('isPublished', CheckboxType::class)
            ->add('tags', CollectionType::class, [
                'entry_type' => IntegerType::class,
                'allow_add'  => true
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(
            [
                'data_class'      => ShopSaveBrandRequest::class,
                'csrf_protection' => false,
            ]);
    }
}
