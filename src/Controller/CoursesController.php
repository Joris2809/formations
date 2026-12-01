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

final class CoursesController extends AbstractController
{
    #[Route('/courses', name: 'courses')]
    public function courses(CourseRepository $courseRepository): Response
    {
        $courses = $courseRepository->findBy(
            ['isPublished' => true],
            ['createdAt' => 'DESC'],
        );

        return $this->render('courses/courses.html.twig', [
            'controller_name' => 'CoursesController',
            'courses' => $courses,
        ]);
    }

    #[Route('/course/{slug}', name: 'course')]
    public function course(
        CourseRepository $repository,
        CommentRepository $commentRepository,
        EntityManagerInterface $manager,
        Request $request,
        string $slug
    ): Response {
        $course = $repository->findOneBy(['slug' => $slug]);

        if (!$course) {
            throw $this->createNotFoundException('Formation introuvable.');
        }

        /** @var User|null $user */
        $user = $this->getUser();
        $alreadyCommented = false;

        if ($user instanceof User) {
            $alreadyCommented = null !== $commentRepository->findOneBy([
                'course' => $course,
                'author' => $user,
            ]);
        }

        $comment = new Comment();
        $form = $this->createForm(CommentType::class, $comment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if (!$user instanceof User) {
                $this->addFlash('error', 'Vous devez être connecté pour poster un commentaire.');

                return $this->redirectToRoute('course', ['slug' => $course->getSlug()]);
            }

            if ($alreadyCommented) {
                $this->addFlash('error', 'Vous avez déjà posté un commentaire pour cette formation.');

                return $this->redirectToRoute('course', ['slug' => $course->getSlug()]);
            }

            $comment
                ->setCourse($course)
                ->setAuthor($user)
                ->setCreatedAt(new \DateTimeImmutable());

            $manager->persist($comment);
            $manager->flush();

            $this->addFlash('success', 'Votre commentaire a bien été ajouté.');

            return $this->redirectToRoute('course', ['slug' => $course->getSlug()]);
        }

        $comments = $commentRepository->findByCourseOrdered($course);

        return $this->render('courses/course.html.twig', [
            'course' => $course,
            'comments' => $comments,
            'form' => $form,
            'alreadyCommented' => $alreadyCommented,
        ]);
    }
}