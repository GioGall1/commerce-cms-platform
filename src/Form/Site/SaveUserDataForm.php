<?php
declare(strict_types=1);

namespace App\Form\Site;


use App\Dto\Requests\Site\SaveUserDataRequest;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Form\Extension\Core\Type\TextType;

/**
 * Форма сохранения данных пользователя
 */
class SaveUserDataForm extends AbstractType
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
            ->add('fio', TextType::class)
            ->add('phone', TextType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'        => SaveUserDataRequest::class,
            'csrf_protection'   => false,
            'allow_extra_fields' => true,
        ]);
    }
}
