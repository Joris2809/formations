<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Entity\User;
use App\Form\CommentType;
use App\Repository\CommentRepository;
use App\Repository\CourseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CommentsController extends AbstractController
{
    #[Route('/course/{slug}/comments', name: 'comments_index', methods: ['GET'])]
    public function index(
        CourseRepository $courseRepository,
        CommentRepository $commentRepository,
        string $slug
    ): Response {
        // Récupération de la formation
        $course = $courseRepository->findOneBy(['slug' => $slug]);

        if (!$course) {
            throw $this->createNotFoundException('Formation introuvable.');
        }

        // Récupération de l'utilisateur connecté
        /** @var User|null $user */
        $user = $this->getUser();

        // Vérification si l'utilisateur a déjà commenté
        $alreadyCommented = false;

        if ($user instanceof User) {
            $alreadyCommented = null !== $commentRepository->findOneBy([
                'course' => $course,
                'author' => $user,
            ]);
        }

        // Création du formulaire
        $comment = new Comment();
        $form = $this->createForm(CommentType::class, $comment);

        // Récupération des commentaires de la formation
        $comments = $commentRepository->findByCourseOrdered($course);

        // Affichage du template des commentaires
        return $this->render('comments/comments.html.twig', [
            'course' => $course,
            'comments' => $comments,
            'form' => $form,
            'alreadyCommented' => $alreadyCommented,
        ]);
    }

    #[Route('/course/{slug}/comments', name: 'comments_create', methods: ['POST'])]
    public function create(
        CourseRepository $courseRepository,
        CommentRepository $commentRepository,
        EntityManagerInterface $manager,
        Request $request,
        string $slug
    ): Response {
        // Récupération de la formation
        $course = $courseRepository->findOneBy(['slug' => $slug]);

        if (!$course) {
            throw $this->createNotFoundException('Formation introuvable.');
        }

        // Vérification de l'utilisateur connecté
        /** @var User|null $user */
        $user = $this->getUser();

        if (!$user instanceof User) {
            $this->addFlash(
                'error',
                'Vous devez être connecté pour poster un commentaire.'
            );

            return $this->redirectToRoute('course', [
                'slug' => $course->getSlug(),
            ]);
        }

        // Vérification si l'utilisateur a déjà commenté
        $alreadyCommented = $commentRepository->findOneBy([
            'course' => $course,
            'author' => $user,
        ]);

        if ($alreadyCommented) {
            $this->addFlash(
                'error',
                'Vous avez déjà posté un commentaire pour cette formation.'
            );

            return $this->redirectToRoute('course', [
                'slug' => $course->getSlug(),
            ]);
        }

        // Création et traitement du formulaire
        $comment = new Comment();
        $form = $this->createForm(CommentType::class, $comment);
        $form->handleRequest($request);

        // Vérification et enregistrement du commentaire
        if ($form->isSubmitted() && $form->isValid()) {

            $comment
                ->setCourse($course)
                ->setAuthor($user)
                ->setCreatedAt(new \DateTimeImmutable());

            $manager->persist($comment);
            $manager->flush();

            $this->addFlash(
                'success',
                'Votre commentaire a bien été ajouté.'
            );

        } else {
            // Récupération des erreurs du formulaire
            foreach ($form->getErrors(true) as $error) {
                $this->addFlash('error', $error->getMessage());
            }
        }

        // Retour vers la page de la formation
        return $this->redirectToRoute('course', [
            'slug' => $course->getSlug(),
        ]);
    }
}