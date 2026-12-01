<?php
// src/Form/ContactType.php

namespace App\Form;

use App\Entity\User;
use App\Form\Model\ContactData;
use App\Repository\UserRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ContactType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('recipient', EntityType::class, [
                'class' => User::class,
                'label' => 'Administrateur destinataire',
                'placeholder' => '-- Choisissez un administrateur --',
                'choice_label' => static fn (User $admin): string => sprintf(
                    '%s %s (%s)',
                    $admin->getFirstName(),
                    $admin->getLastName(),
                    $admin->getEmail()
                ),
                'query_builder' => static fn (UserRepository $repo) => $repo
                    ->createQueryBuilder('u')
                    ->andWhere('u.roles LIKE :role')
                    ->andWhere('u.isDisabled = :disabled')
                    ->setParameter('role', '%"ROLE_ADMIN"%')
                    ->setParameter('disabled', false)
                    ->orderBy('u.lastName', 'ASC')
                    ->addOrderBy('u.firstName', 'ASC'),
            ])
            ->add('name', TextType::class, [
                'label' => 'Votre nom complet',
                'attr' => ['placeholder' => 'Jean Dupont'],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Votre adresse e-mail',
                'attr' => ['placeholder' => 'jean.dupont@exemple.com'],
            ])
            ->add('subject', TextType::class, [
                'label' => 'Sujet',
                'attr' => ['placeholder' => 'Demande de renseignements sur une formation'],
            ])
            ->add('message', TextareaType::class, [
                'label' => 'Message',
                'attr' => [
                    'rows' => 6,
                    'placeholder' => 'Rédigez votre message ici...',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ContactData::class,
        ]);
    }
}