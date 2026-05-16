<?php
declare(strict_types=1);

namespace App\Form\Admin;

use App\Dto\Requests\Admin\ContentBlogPostSaveRequest;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

/**
 * Базовая форма запроса Page.addProduct()
 */
class ContentBlogPostForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        parent::buildForm($builder, $options);

        $builder
            ->add('title', TextType::class, [
                'required' => true,
                'constraints' => [
                    new NotBlank([])
                ],
            ])
            ->add('alias', TextType::class, [
                'required' => true,
                'constraints' => [
                    new NotBlank([])
                ],
            ])
            ->add('postId', HiddenType::class)
            ->add('body', TextType::class)
            ->add('image', TextType::class)
            ->add('isPublished', CheckboxType::class)
            ->add('tags', CollectionType::class, [
                'entry_type' => IntegerType::class,
                'allow_add' => true
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'        => ContentBlogPostSaveRequest::class,
            'csrf_protection'   => false,
                               ]);
    }
}
