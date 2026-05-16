<?php
declare(strict_types=1);

namespace App\Form\Admin\Marketing\Coupons;


use App\Dto\Requests\Api\Marketing\Coupons\ApiShopMarketingCouponChangeStatusRequest;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Форма запроса: Изменение статуса активности купона
 */
class ShopMarketingCouponChangeStatusForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        parent::buildForm($builder, $options);

        $builder
            ->add('newStatus', CheckboxType::class)
            ->add('oldStatus', CheckboxType::class)
            ->add('couponId', IntegerType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'        => ApiShopMarketingCouponChangeStatusRequest::class,
            'csrf_protection'   => false,
            'allow_extra_fields' => true,
        ]);
    }
}
