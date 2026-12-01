<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Form\UserType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[Route('/admin/users')]
final class AdminUserController extends AbstractController
{
    #[Route('', name: 'app_admin_users', methods: ['GET'])]
    public function index(UserRepository $repository): Response
    {
        $users = $repository->findBy([], [
            'lastName' => 'ASC',
            'firstName' => 'ASC'
        ]);

        return $this->render('admin/users/users.html.twig', [
            'users' => $users,
        ]);
    }

    #[Route('/new', name: 'app_admin_user_new')]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        $user = new User();
        $user->setCreatedAt(new \DateTimeImmutable());
        $user->setIsDisabled(false);

        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Récupération et hachage du mot de passe
            $plainPassword = $form->get('plainPassword')->getData();

            $user->setPassword(
                $passwordHasher->hashPassword($user, $plainPassword)
            );

            // Attribution du rôle choisi
            $user->setRoles([$form->get('role')->getData()]);

            $entityManager->persist($user);
            $entityManager->flush();

            $this->addFlash('success', 'Utilisateur ajouté avec succès.');

            return $this->redirectToRoute('app_admin_users');
        }

        return $this->render('admin/users/form.html.twig', [
            'form' => $form,
            'title' => 'Ajouter un utilisateur',
            'is_edit' => false,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_user_edit', requirements: ['id' => '\d+'])]
    public function edit(
        User $user,
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        $currentRole = in_array('ROLE_ADMIN', $user->getRoles(), true)
            ? 'ROLE_ADMIN'
            : 'ROLE_USER';

        $form = $this->createForm(UserType::class, $user, [
            'is_edit' => true,
            'current_role' => $currentRole,
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Mise à jour du rôle
            $user->setRoles([$form->get('role')->getData()]);

            // Le mot de passe n'est modifié que si un nouveau est renseigné
            $plainPassword = $form->get('plainPassword')->getData();

            if (!empty($plainPassword)) {
                $user->setPassword(
                    $passwordHasher->hashPassword($user, $plainPassword)
                );
            }

            $entityManager->flush();

            $this->addFlash('success', 'Utilisateur modifié avec succès.');

            return $this->redirectToRoute('app_admin_users');
        }

        return $this->render('admin/users/form.html.twig', [
            'form' => $form,
            'title' => 'Modifier un utilisateur',
            'is_edit' => true,
        ]);
    }

    #[Route('/{id}/toggle', name: 'app_admin_user_toggle', methods: ['POST'])]
    public function toggle(
        User $user,
        Request $request,
        EntityManagerInterface $manager
    ): Response {
        if (!$this->isCsrfTokenValid(
            'toggle_user_'.$user->getId(),
            $request->getPayload()->getString('_token')
        )) {
            $this->addFlash('error', 'Jeton de sécurité invalide.');

            return $this->redirectToRoute('app_admin_users');
        }

        $user->setIsDisabled(!$user->isDisabled());

        $manager->flush();

        $this->addFlash(
            'success',
            sprintf(
                'Le compte de %s %s a été modifié.',
                $user->getFirstName(),
                $user->getLastName()
            )
        );

        return $this->redirectToRoute('app_admin_users');
    }

    #[Route('/{id}/delete', name: 'app_admin_user_delete', methods: ['POST'])]
    public function delete(
        User $user,
        Request $request,
        EntityManagerInterface $manager
    ): Response {
        if (!$this->isCsrfTokenValid(
            'delete_user_'.$user->getId(),
            $request->getPayload()->getString('_token')
        )) {
            $this->addFlash('error', 'Jeton de sécurité invalide.');

            return $this->redirectToRoute('app_admin_users');
        }

        $name = $user->getFirstName().' '.$user->getLastName();

        $manager->remove($user);
        $manager->flush();

        $this->addFlash('success', sprintf('Le compte de %s a été supprimé.', $name));

        return $this->redirectToRoute('app_admin_users');
    }
}
