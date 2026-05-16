<?php
declare(strict_types=1);

namespace App\Form\Admin\Subscribers;


use App\Dto\Requests\Admin\SubscribeAddRequest;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;

/**
 * Форма подписки на рассылку
 */
class SubscriberEmailAddForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        parent::buildForm($builder, $options);

        $builder

            ->add('email', EmailType::class, [
                'required' => true,
                'invalid_message' => 'Некорректный email адрес',
                'constraints' => [
                    new Email(),
                ],

            ])
            ->add('isEmailConfirmated', CheckboxType::class, [
                'required' => false,
            ])
            ->add('isActive', CheckboxType::class, [
                'required' => false,
            ])
            ->add('subscriberId', IntegerType::class, [
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'        => SubscribeAddRequest::class,
            'csrf_protection'   => false,
            'allow_extra_fields' => true,
        ]);
    }
}
