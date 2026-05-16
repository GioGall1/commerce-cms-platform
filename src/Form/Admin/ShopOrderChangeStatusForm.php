<?php
declare(strict_types=1);

namespace App\Form\Admin;

use App\Dto\Requests\Admin\ShopCategoryRemoveRequest;
use App\Dto\Requests\Admin\ShopOrderChangeStatusRequest;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Базовая форма запроса Order.changeOrderStatus()
 */
class ShopOrderChangeStatusForm extends AbstractType
{

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        parent::buildForm($builder, $options);

        $builder
            ->add('newStatus', IntegerType::class)
            ->add('orderId', IntegerType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'        => ShopOrderChangeStatusRequest::class,
            'csrf_protection'   => false,
        ]);
    }
}
