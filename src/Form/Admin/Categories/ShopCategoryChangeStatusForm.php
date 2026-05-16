<?php
declare(strict_types=1);

namespace App\Form\Admin\Categories;


use App\Dto\Requests\Api\Categories\ApiShopCategoryChangeStatusRequest;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Форма запроса: Изменение статуса активности категории
 */
class ShopCategoryChangeStatusForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        parent::buildForm($builder, $options);

        $builder
            ->add('newStatus', CheckboxType::class)
            ->add('oldStatus', CheckboxType::class)
            ->add('categoryId', IntegerType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'        => ApiShopCategoryChangeStatusRequest::class,
            'csrf_protection'   => false,
            'allow_extra_fields' => true,
        ]);
    }
}
