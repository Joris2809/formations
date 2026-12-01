<?php

namespace App\Controller\Admin;

use App\Entity\News;
use App\Form\NewsType;
use App\Repository\NewsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/admin/news')]
final class AdminNewsController extends AbstractController
{
    // Liste des actualités
    #[Route('', name: 'app_admin_news', methods: ['GET'])]
    public function index(NewsRepository $repository): Response
    {
        return $this->render('admin/news/news.html.twig', [
            'news' => $repository->findBy([], ['createdAt' => 'DESC']),
        ]);
    }

    // Ajouter une actualité
    #[Route('/new', name: 'app_admin_news_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $manager,
        SluggerInterface $slugger
    ): Response {

        $news = new News();

        $form = $this->createForm(NewsType::class, $news); 
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // Génération du slug à partir du titre
            $news->setSlug(
                strtolower($slugger->slug($news->getTitle())->toString())
            );

            // Date de publication
            if ($news->isPublished()) {
                $news->setPublishedAt(new \DateTimeImmutable());
            }

            $manager->persist($news);
            $manager->flush();

            $this->addFlash('success', 'L’actualité a bien été ajoutée.');

            return $this->redirectToRoute('app_admin_news');
        }

        return $this->render('admin/news/form.html.twig', [
            'form' => $form,
            'title' => 'Ajouter une actualité',
            'button_label' => 'Ajouter l’actualité',
        ]);
    }

    // Modifier une actualité
    #[Route('/{id}/edit', name: 'app_admin_news_edit', methods: ['GET', 'POST'])]
    public function edit(
        News $news,
        Request $request,
        EntityManagerInterface $manager,
        SluggerInterface $slugger
    ): Response {

        $form = $this->createForm(NewsType::class, $news);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // Mise à jour du slug
            $news->setSlug(
                strtolower($slugger->slug($news->getTitle())->toString())
            );

            $news->setUpdatedAt(new \DateTimeImmutable());

            if ($news->isPublished() && null === $news->getPublishedAt()) {
                $news->setPublishedAt(new \DateTimeImmutable());
            }

            if (!$news->isPublished()) {
                $news->setPublishedAt(null);
            }

            $manager->flush();

            $this->addFlash('success', 'L’actualité a bien été modifiée.');

            return $this->redirectToRoute('app_admin_news');
        }

        return $this->render('admin/news/form.html.twig', [
            'form' => $form,
            'title' => 'Modifier une actualité',
            'button_label' => 'Enregistrer les modifications',
        ]);
    }

    // Publier / masquer une actualité
    #[Route('/{id}/toggle', name: 'app_admin_news_toggle', methods: ['POST'])]
    public function toggle(
        News $news,
        Request $request,
        EntityManagerInterface $manager
    ): Response {

        if ($this->isCsrfTokenValid(
            'toggle'.$news->getId(),
            $request->getPayload()->getString('_token')
        )) {

            $news->setIsPublished(!$news->isPublished());

            if ($news->isPublished()) {
                $news->setPublishedAt(new \DateTimeImmutable());
            } else {
                $news->setPublishedAt(null);
            }

            $manager->flush();

            $this->addFlash('success', sprintf(
                'L’actualité « %s » est maintenant %s.',
                $news->getTitle(),
                $news->isPublished() ? 'publiée' : 'masquée'
            ));

        } else {
            $this->addFlash('error', 'Action refusée : jeton de sécurité invalide.');
        }

        return $this->redirectToRoute('app_admin_news');
    }

    // Supprimer une actualité
    #[Route('/{id}/delete', name: 'app_admin_news_delete', methods: ['POST'])]
    public function delete(
        News $news,
        Request $request,
        EntityManagerInterface $manager
    ): Response {

        if ($this->isCsrfTokenValid(
            'delete'.$news->getId(),
            $request->getPayload()->getString('_token')
        )) {

            $title = $news->getTitle();

            $manager->remove($news);
            $manager->flush();

            $this->addFlash(
                'success',
                sprintf('L’actualité « %s » a bien été supprimée.', $title)
            );

        } else {
            $this->addFlash('error', 'Action refusée : jeton de sécurité invalide.');
        }

        return $this->redirectToRoute('app_admin_news');
    }
}
