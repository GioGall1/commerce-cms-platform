<?php
declare(strict_types=1);

namespace App\Form\Site;


use App\Dto\Requests\Site\FeedbackFormRequest;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;

/**
 * Форма сообщения через форму обратной связи
 */
class FeedBackSendMessageForm extends AbstractType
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
            ->add('name', TextType::class, [
                'required' => true,
                'invalid_message' => 'Пожалуйста, введите ваше имя',
            ])
            ->add('message', TextareaType::class, [
                'required' => true,
                'invalid_message' => 'Пожалуйста, введите сообщение.',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'        => FeedbackFormRequest::class,
            'csrf_protection'   => false,
            'allow_extra_fields' => true,
        ]);
    }
}
