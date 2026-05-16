<?php
declare(strict_types=1);

namespace App\Form\Admin;

use App\Dto\Requests\Admin\TagSaveTagRequest;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

/**
 * Базовая форма запроса Shop.saveProduct()
 */
class TagSaveTagForm extends AbstractType
{

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        parent::buildForm($builder, $options);

        $builder
            ->add('name', TextType::class, [
                'required' => true,
                'constraints' => [
                    new NotBlank([])
                ],
            ])
            ->add('metaDescription', TextType::class)
            ->add('metaTitle', TextType::class)
            ->add('tagId', IntegerType::class, [
                     'required' => false,
                 ])
            ->add('isActive', CheckboxType::class, [
                'required' => false,
            ])
            ->add('alias', TextType::class, [
                'required' => true,
                'constraints' => [
                    new NotBlank([])
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(
            [
                'data_class'      => TagSaveTagRequest::class,
                'csrf_protection' => false,
            ]
        );
    }
}
