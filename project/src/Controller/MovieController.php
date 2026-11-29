<?php

namespace App\Controller;

use App\Repository\MovieRepository;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MovieController extends AbstractController
{
    #[Route('/movies', name: 'movie_index')]
    public function index(
        Request $request,
        MovieRepository $movieRepository
    ): Response {
        $search = $request->query->get('search', '');
        $genre = $request->query->get('genre', '');
        $sort = $request->query->get('sort', '');

        $movies = $movieRepository->findByFilters(
            $search,
            $genre,
            $sort
        );

        $genres = $movieRepository->findAllGenres();

        return $this->render('movie/movies.html.twig', [
            'movies' => $movies,
            'genres' => $genres,
            'search' => $search,
            'selectedGenre' => $genre,
            'selectedSort' => $sort,
        ]);
    }
}
