<?php
declare(strict_types=1);

namespace App\Form\Admin;

use App\Dto\Requests\Admin\GiftInOrderPromotionSaveRequest;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

/**
 * Форма запроса для сохранения акции "Подарок при заказе"
 */
class GiftInOrderPromotionSaveForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        parent::buildForm($builder, $options);

        $builder
            ->add('id', IntegerType::class)
            ->add('name', TextType::class, [
                'required' => true,
                'constraints' => [
                    new NotBlank([])
                ],
            ])
            ->add('orderAmountFrom', IntegerType::class)
            ->add('orderAmountTo', IntegerType::class)
            ->add('isActive', CheckboxType::class)
            ->add('giftsIds', CollectionType::class, [
                'entry_type' => IntegerType::class,
                'allow_add' => true
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'        => GiftInOrderPromotionSaveRequest::class,
            'csrf_protection'   => false,
        ]);
    }
}
