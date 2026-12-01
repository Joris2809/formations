<?php

namespace App\Controller\Admin;

use App\Entity\Course;
use App\Form\CourseType;
use App\Repository\CourseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/admin/courses')]
final class AdminCourseController extends AbstractController
{
    // Liste des cours
    #[Route('', name: 'app_admin_courses', methods: ['GET'])]
    public function index(CourseRepository $repository): Response
    {
        return $this->render('admin/courses/courses.html.twig', [
            'courses' => $repository->findBy([], ['createdAt' => 'DESC']),
        ]);
    }

    // Ajouter un cours
    #[Route('/new', name: 'app_admin_course_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $manager,
        SluggerInterface $slugger
    ): Response {
        $course = new Course();

        $form = $this->createForm(CourseType::class, $course);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $course->setCreatedAt(new \DateTimeImmutable());

            $course->setSlug(
                strtolower($slugger->slug($course->getName())->toString())
            );

            $manager->persist($course);
            $manager->flush();

            $this->addFlash('success', 'Le cours a bien été ajouté.');

            return $this->redirectToRoute('app_admin_courses');
        }

        return $this->render('admin/courses/form.html.twig', [
            'form' => $form,
            'title' => 'Ajouter un cours',
            'button_label' => 'Ajouter le cours',
        ]);
    }

    // Modifier un cours
    #[Route('/{id}/edit', name: 'app_admin_course_edit', methods: ['GET', 'POST'])]
    public function edit(
        Course $course,
        Request $request,
        EntityManagerInterface $manager,
        SluggerInterface $slugger
    ): Response {
        $form = $this->createForm(CourseType::class, $course);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $course->setSlug(
                strtolower($slugger->slug($course->getName())->toString())
            );

            $course->setUpdatedAt(new \DateTimeImmutable());

            $manager->flush();

            $this->addFlash('success', 'Le cours a bien été modifié.');

            return $this->redirectToRoute('app_admin_courses');
        }

        return $this->render('admin/courses/form.html.twig', [
            'form' => $form,
            'title' => 'Modifier un cours',
            'button_label' => 'Enregistrer les modifications',
        ]);
    }

    // Afficher / masquer un cours
    #[Route('/{id}/toggle', name: 'app_admin_course_toggle', methods: ['POST'])]
    public function toggle(
        Course $course,
        Request $request,
        EntityManagerInterface $manager
    ): Response {
        if ($this->isCsrfTokenValid(
            'toggle'.$course->getId(),
            $request->getPayload()->getString('_token')
        )) {
            $course->setIsPublished(!$course->isPublished());
            $manager->flush();

            $this->addFlash('success', sprintf(
                'La formation « %s » est maintenant %s.',
                $course->getName(),
                $course->isPublished() ? 'visible' : 'masquée'
            ));
        } else {
            $this->addFlash('error', 'Action refusée : jeton de sécurité invalide.');
        }

        return $this->redirectToRoute('app_admin_courses');
    }

    // Supprimer un cours
    #[Route('/{id}/delete', name: 'app_admin_course_delete', methods: ['POST'])]
    public function delete(
        Course $course,
        Request $request,
        EntityManagerInterface $manager
    ): Response {
        if ($this->isCsrfTokenValid(
            'delete'.$course->getId(),
            $request->getPayload()->getString('_token')
        )) {
            $name = $course->getName();

            $manager->remove($course);
            $manager->flush();

            $this->addFlash(
                'success',
                sprintf('La formation « %s » a bien été supprimée.', $name)
            );
        } else {
            $this->addFlash('error', 'Action refusée : jeton de sécurité invalide.');
        }

        return $this->redirectToRoute('app_admin_courses');
    }
}
