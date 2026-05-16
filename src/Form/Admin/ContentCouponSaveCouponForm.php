<?php
declare(strict_types=1);

namespace App\Form\Admin;

use App\Dto\Requests\Admin\ContentCouponSaveCouponRequest;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ContentCouponSaveCouponForm extends AbstractType {


    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        parent::buildForm($builder, $options);

        $builder
            ->add('couponId', IntegerType::class)
            ->add('code', TextType::class)
            ->add('discount_amount', IntegerType::class)
            ->add('discount_type', ChoiceType::class, [
                'choices' => [
                    '0' => 0,
                    '1' => 1,
                ],
            ])
            ->add('isPublished', CheckboxType::class)
            ->add('start_datetime', DateType::class, [
                'widget' => 'single_text',
                'format' => 'yyyy-MM-dd',
                'input'  => 'datetime_immutable',
            ])
            ->add('end_datetime', DateType::class, [
                'widget' => 'single_text',
                'format' => 'yyyy-MM-dd',
                'input'  => 'datetime_immutable',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'        => ContentCouponSaveCouponRequest::class,
            'csrf_protection'   => false,
        ]);
    }
}
