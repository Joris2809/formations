<?php
// src/Form/Model/ContactData.php

namespace App\Form\Model;

use App\Entity\User;
use Symfony\Component\Validator\Constraints as Assert;

class ContactData
{
    #[Assert\NotBlank(message: 'Veuillez renseigner votre nom.')]
    #[Assert\Length(min: 2, max: 120)]
    public ?string $name = null;

    #[Assert\NotBlank(message: 'Veuillez renseigner votre adresse e-mail.')]
    #[Assert\Email(message: 'L\'adresse e-mail "{{ value }}" n\'est pas valide.')]
    public ?string $email = null;

    #[Assert\NotNull(message: 'Veuillez sélectionner un administrateur destinataire.')]
    public ?User $recipient = null;

    #[Assert\NotBlank(message: 'Veuillez indiquer le sujet de votre message.')]
    #[Assert\Length(min: 3, max: 150)]
    public ?string $subject = null;

    #[Assert\NotBlank(message: 'Veuillez saisir votre message.')]
    #[Assert\Length(
        min: 10,
        minMessage: 'Votre message doit contenir au moins {{ limit }} caractères.'
    )]
    public ?string $message = null;
}