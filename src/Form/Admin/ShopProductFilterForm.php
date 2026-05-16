<?php
declare(strict_types=1);

namespace App\Form\Admin;

use App\Dto\Requests\Admin\ShopProductFilterRequest;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Admin: Форма запроса на товары отфильтрованные согласно параметрам
 */
class ShopProductFilterForm extends AbstractType
{

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        parent::buildForm($builder, $options);

        $builder
            ->add('currentPage', IntegerType::class)
            ->add('start', IntegerType::class)
            ->add('length', IntegerType::class)
            ->add('searchValue', TextType::class)
            ->add('sortBy', IntegerType::class, [
                'empty_data' => '0',
            ])
            ->add('page', IntegerType::class, [
                'empty_data' => '1',
            ])
            ->add('categories', CollectionType::class, [
                'entry_type' => IntegerType::class,
                'allow_add' => true
            ])
            ->add('tags', CollectionType::class, [
                'entry_type' => IntegerType::class,
                'allow_add' => true
            ])
            ->add('brands', CollectionType::class, [
                'entry_type' => IntegerType::class,
                'allow_add' => true
            ])
            ->add('priceFrom', IntegerType::class)
            ->add('priceTo', IntegerType::class)
            ->add('onlyDiscountProducts', CheckboxType::class)
            ->add('exportAll', HiddenType::class, [
                'empty_data' => '0',
            ])
            ->add('numberProductsPerPage', IntegerType::class)
            ->add('sortBy', ChoiceType::class, [
                'choices'  => [
                    'price'     => 'price',
                    'createdAt' => 'createdAt',
                    'name'      => 'name',
                ],
                'empty_data' => 'price',
            ])
            ->add('orderBy', ChoiceType::class, [
                'choices'  => [
                    'ASC'  => 'ASC',
                    'DESC' => 'DESC',
                ],
                'empty_data' => 'ASC',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'        => ShopProductFilterRequest::class,
            'csrf_protection'   => false,
        ]);
    }
}
