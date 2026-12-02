<?php

namespace App\Controller\Admin;

use App\Entity\Comment;
use App\Repository\CommentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/comments')]
final class AdminCommentController extends AbstractController
{
    // Liste des commentaires
    #[Route('', name: 'app_admin_comments', methods: ['GET'])]
    public function index(CommentRepository $repository): Response
    {
        $comments = $repository->findBy(
            [],
            ['createdAt' => 'DESC']
        );

        $activeComments = 0;
        $disabledComments = 0;

        foreach ($comments as $comment) {
            if ($comment->isDisabled()) {
                $disabledComments++;
            } else {
                $activeComments++;
            }
        }

        return $this->render('admin/comments/comments.html.twig', [
            'comments' => $comments,
            'activeComments' => $activeComments,
            'disabledComments' => $disabledComments,
        ]);
    }

    // Désactiver un commentaire
    #[Route('/{id}/toggle', name: 'app_admin_comment_toggle', methods: ['POST'])]
    public function toggle(
        Comment $comment,
        Request $request,
        EntityManagerInterface $manager
    ): Response {

        if (!$this->isCsrfTokenValid(
            'toggle_comment_'.$comment->getId(),
            $request->getPayload()->getString('_token')
        )) {
            $this->addFlash(
                'error',
                'Action refusée : jeton de sécurité invalide.'
            );

            return $this->redirectToRoute('app_admin_comments');
        }

        // Si le commentaire est actif, on le désactive
        if (!$comment->isDisabled()) {

            $message = trim(
                $request->getPayload()->getString('moderationMessage')
            );

            if ($message === '') {
                $this->addFlash(
                    'error',
                    'Veuillez indiquer un message expliquant pourquoi le commentaire est désactivé.'
                );

                return $this->redirectToRoute('app_admin_comments');
            }

            $comment->setIsDisabled(true);
            $comment->setModerationMessage($message);

            $this->addFlash(
                'success',
                'Le commentaire a bien été désactivé.'
            );

        } else {

            // Réactiver le commentaire
            $comment->setIsDisabled(false);
            $comment->setModerationMessage(null);

            $this->addFlash(
                'success',
                'Le commentaire a bien été réactivé.'
            );
        }

        $manager->flush();

        return $this->redirectToRoute('app_admin_comments');
    }
}
