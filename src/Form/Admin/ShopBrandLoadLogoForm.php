<?php
declare(strict_types=1);

namespace App\Form\Admin;

use App\Dto\Requests\Admin\Brands\ShopBrandLoadLogoRequest;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\All;
use Symfony\Component\Validator\Constraints\Count;
use Symfony\Component\Validator\Constraints\File;

/**
 * Базовая форма запроса Shop.addBrand()
 */
class ShopBrandLoadLogoForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        parent::buildForm($builder, $options);

        $builder
            ->add('brandId', IntegerType::class)
            ->add('logo', FileType::class, [
                // unmapped means that this field is not associated to any entity property
                'required' => true,
                'multiple' => true,
                'data_class' => null,
                // unmapped fields can't define their validation using annotations
                // in the associated entity, so you can use the PHP constraint classes
                'constraints' => [
                    new Count(['max' => 1]),
                    new All([
                        new File([
                            'maxSize' => '2048k',
                            'mimeTypes' => [
                                'image/jpeg',
                                'image/png'
                            ],
                        ])
                    ])
                ],
                'attr' => [
                    'accept' => '.jpg, .jpeg, .png'
                ],
            ])


        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'        => ShopBrandLoadLogoRequest::class,
            'csrf_protection'   => false,
        ]);
    }
}
