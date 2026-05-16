<?php
declare(strict_types=1);

namespace App\Form\Admin;

use App\Dto\Requests\Admin\CustomBlockRemoveRequest;
use App\Dto\Requests\Admin\ShopOrderRemoveRequest;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Базовая форма запроса Shop.addProduct()
 */
class ShopOrderRemoveForm extends AbstractType
{

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        parent::buildForm($builder, $options);

        $builder
            ->add('orderId', IntegerType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'        => ShopOrderRemoveRequest::class,
            'csrf_protection'   => false,
        ]);
    }
}
