<?php
// src/Controller/ContactController.php

namespace App\Controller;

use App\Entity\User;
use App\Form\ContactType;
use App\Form\Model\ContactData;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Attribute\Route;

final class ContactController extends AbstractController
{
    #[Route('/contact', name: 'contact', methods: ['GET', 'POST'])]
    public function index(Request $request, MailerInterface $mailer): Response
    {
        $contactData = new ContactData();

        // Pré-remplissage automatique si un utilisateur est connecté
        $currentUser = $this->getUser();
        if ($currentUser instanceof User) {
            $contactData->name = trim($currentUser->getFirstName() . ' ' . $currentUser->getLastName());
            $contactData->email = $currentUser->getEmail();
        }

        $form = $this->createForm(ContactType::class, $contactData);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $recipient = $contactData->recipient;

            // Vérification de sécurité côté serveur
            if (!$recipient instanceof User || !in_array('ROLE_ADMIN', $recipient->getRoles(), true)) {
                $this->addFlash('error', 'Le destinataire sélectionné n\'est pas un administrateur valide.');

                return $this->redirectToRoute('contact');
            }

            $email = (new Email())
                ->from(new Address($contactData->email, $contactData->name))
                ->replyTo(new Address($contactData->email, $contactData->name))
                ->to(new Address(
                    $recipient->getEmail(),
                    trim($recipient->getFirstName() . ' ' . $recipient->getLastName())
                ))
                ->subject('[Contact Formations] ' . $contactData->subject)
                ->text(sprintf(
                    "Nouveau message envoyé depuis le formulaire de contact :\n\n" .
                    "Expéditeur : %s (%s)\n" .
                    "Destinataire : %s %s\n" .
                    "Sujet : %s\n\n" .
                    "Message :\n%s",
                    $contactData->name,
                    $contactData->email,
                    $recipient->getFirstName(),
                    $recipient->getLastName(),
                    $contactData->subject,
                    $contactData->message
                ));

            $mailer->send($email);

            $this->addFlash(
                'success',
                sprintf(
                    'Votre message a bien été envoyé à %s %s.',
                    $recipient->getFirstName(),
                    $recipient->getLastName()
                )
            );

            return $this->redirectToRoute('contact');
        }

        return $this->render('contact/contact.html.twig', [
            'contactForm' => $form,
        ]);
    }
    
}
