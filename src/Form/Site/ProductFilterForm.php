<?php
declare(strict_types=1);

namespace App\Form\Site;

use App\Dto\Requests\Site\ProductFilterRequest;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Форма запроса фильтра товаров
 * Page.addProduct()
 */
class ProductFilterForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        parent::buildForm($builder, $options);

        $builder
            ->add('currentPage', IntegerType::class)
            ->add('sortBy', IntegerType::class, [
                'empty_data' => '0',
            ])
            ->add('page', IntegerType::class, [
                'empty_data' => '1',
            ])
            ->add('categoryIds', CollectionType::class, [
                'entry_type' => IntegerType::class,
                'allow_add' => true
            ])
            ->add('tagIds', CollectionType::class, [
                'entry_type' => IntegerType::class,
                'allow_add' => true
            ])
            ->add('brandIds', CollectionType::class, [
                'entry_type' => IntegerType::class,
                'allow_add' => true
            ])
            ->add('priceFrom', IntegerType::class)
            ->add('priceTo', IntegerType::class)
            ->add('onlyDiscountProducts', CheckboxType::class)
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
            'data_class'        => ProductFilterRequest::class,
            'csrf_protection'   => false,
            'allow_extra_fields' => true,
        ]);
    }
}
