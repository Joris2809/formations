<?php

namespace App\Form;

use App\Entity\News;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class NewsType extends AbstractType
{
    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void {

        $builder
            ->add('title', TextType::class, [
                'label' => 'Titre de l’actualité',
                'attr' => [
                    'class' => 'input input-bordered w-full',
                ],
            ])

            ->add('introduction', TextareaType::class, [
                'label' => 'Introduction',
                'attr' => [
                    'class' => 'textarea textarea-bordered w-full',
                    'rows' => 3,
                ],
            ])

            ->add('content', TextareaType::class, [
                'label' => 'Contenu complet',
                'attr' => [
                    'class' => 'textarea textarea-bordered w-full',
                    'rows' => 8,
                ],
            ])

            ->add('image', TextType::class, [
                'label' => 'Image',
                'required' => false,
                'attr' => [
                    'class' => 'input input-bordered w-full',
                    'placeholder' => 'Ex : actualite-symfony.jpg',
                ],
            ])

            ->add('isPublished', CheckboxType::class, [
                'label' => 'Publier cette actualité',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => News::class,
        ]);
    }
}
