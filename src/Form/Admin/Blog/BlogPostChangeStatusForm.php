<?php
declare(strict_types=1);

namespace App\Form\Admin\Blog;


use App\Dto\Requests\Api\Blog\BlogPostChangeStatusRequest;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Форма запроса на изменении статуса активности бренда
 */
class BlogPostChangeStatusForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        parent::buildForm($builder, $options);

        $builder
            ->add('newStatus', CheckboxType::class)
            ->add('oldStatus', CheckboxType::class)
            ->add('postId', IntegerType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'        => BlogPostChangeStatusRequest::class,
            'csrf_protection'   => false,
            'allow_extra_fields' => true,
        ]);
    }
}
