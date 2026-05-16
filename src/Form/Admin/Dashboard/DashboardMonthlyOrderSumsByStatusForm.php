<?php
declare(strict_types=1);

namespace App\Form\Admin\Dashboard;

use App\Dto\Requests\Admin\DashboardGetMonthlyOrderSumsByStatusRequest;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 *Dashboard.getMonthlyOrderSumsByStatusForm()
 */
class DashboardMonthlyOrderSumsByStatusForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        parent::buildForm($builder, $options);

        $builder
            ->add('year', NumberType::class)
            ->add('orderStatus', CollectionType::class, [
                'entry_type' => IntegerType::class,
                'allow_add' => true
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'        => DashboardGetMonthlyOrderSumsByStatusRequest::class,
            'csrf_protection'   => false,
        ]);
    }
}
