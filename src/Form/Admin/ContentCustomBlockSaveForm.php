<?php
declare(strict_types=1);

namespace App\Form\Admin;

use App\Dto\Requests\Admin\CustomBlockSaveRequest;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ContentCustomBlockSaveForm extends AbstractType {

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        parent::buildForm($builder, $options);
        $builder
            ->add('customBlockId', IntegerType::class)
            ->add('customBlockDescription', TextType::class)
            ->add('url', TextType::class)
            ->add('title', TextType::class)
            ->add('weight', IntegerType::class)
            ->add('body', TextType::class);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'        =>  CustomBlockSaveRequest::class,
            'csrf_protection'   => false,
        ]);
    }
}
