<?php
declare(strict_types=1);

namespace App\Form\Site;


use App\Dto\Requests\Site\UserRegistrationRequest;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;
use Symfony\Component\Form\Extension\Core\Type\TextType;

/**
 * Форма запроса регистрации нового покупателя
 */
class UserRegistrationForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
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
            ->add('password', PasswordType::class, [
                'required' => true,
                'constraints' => [
                    new NotBlank(),
                    new Length(['min' => 6]),
                ],
                'invalid_message' => 'Пароль должен состоять минимум из %num% символов',
                'invalid_message_parameters' => ['%num%' => 6],
            ])
            ->add('confirmPassword', PasswordType::class, [
                'required' => true,
                'constraints' => [
                    new NotBlank(),
                    new Length(['min' => 6]),
                ],
                'invalid_message' => 'Подтверждение пароля должно состоять минимум из %num% символов',
                'invalid_message_parameters' => ['%num%' => 6],
            ])
            ->add('agreeRules', CheckboxType::class, [
                'required' => true,
            ])
            ->add('agreeNewsletter', CheckboxType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class'        => UserRegistrationRequest::class,
            'csrf_protection'   => false,
            'allow_extra_fields' => true,
        ]);
    }
}
