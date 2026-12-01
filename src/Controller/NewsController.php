<?php

namespace App\Controller;

use App\Repository\NewsRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class NewsController extends AbstractController
{
    #[Route('/news', name: 'news', methods: ['GET'])]
    public function index(
        NewsRepository $newsRepository,
        PaginatorInterface $paginator,
        Request $request
    ): Response {

        // Récupération uniquement des actualités publiées
        $queryBuilder = $newsRepository->createOrderedQueryBuilder(true);

        // Pagination : 4 actualités par page
        $pagination = $paginator->paginate(
            $queryBuilder,
            $request->query->getInt('page', 1),
            4
        );

        return $this->render('news/news.html.twig', [
            'pagination' => $pagination,
        ]);
    }
}
