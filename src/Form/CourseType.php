<?php

namespace App\Form;

use App\Entity\Course;
use App\Entity\Category;
use App\Entity\Level;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CourseType extends AbstractType
{
    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom du cours',
                'attr' => ['class' => 'input input-bordered w-full'],
            ])

            ->add('smallDescription', TextareaType::class, [
                'label' => 'Courte description',
                'attr' => ['class' => 'textarea textarea-bordered w-full'],
            ])

            ->add('fullDescription', TextareaType::class, [
                'label' => 'Description complète',
                'attr' => ['class' => 'textarea textarea-bordered w-full', 'rows' => 6],
            ])

            ->add('image', TextType::class, [
                'label' => 'Image',
                'required' => false,
                'attr' => [
                    'class' => 'input input-bordered w-full',
                    'placeholder' => 'Ex : formation-symfony.jpg',
                ],
            ])

            ->add('program', TextType::class, [
                'label' => 'Programme',
                'required' => false,
                'attr' => [
                    'class' => 'input input-bordered w-full',
                    'placeholder' => 'Ex : programme-symfony.pdf',
                ],
            ])

            ->add('duration', TextType::class, [
                'label' => 'Durée',
                'attr' => [
                    'class' => 'input input-bordered w-full',
                    'placeholder' => 'Ex : 3 jours',
                ],
            ])

            ->add('price', NumberType::class, [
                'label' => 'Prix (€)',
                'scale' => 2,
                'attr' => ['class' => 'input input-bordered w-full'],
            ])

            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'name',
                'label' => 'Catégorie',
                'placeholder' => 'Choisir une catégorie',
                'attr' => ['class' => 'select select-bordered w-full'],
            ])

            ->add('level', EntityType::class, [
                'class' => Level::class,
                'choice_label' => 'name',
                'label' => 'Niveau',
                'placeholder' => 'Choisir un niveau',
                'attr' => ['class' => 'select select-bordered w-full'],
            ])

            ->add('isPublished', CheckboxType::class, [
                'label' => 'Publier ce cours',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Course::class,
        ]);
    }
}
