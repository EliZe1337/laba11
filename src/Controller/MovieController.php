<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MovieController extends AbstractController
{
    private $movies = [
        [
            'id' => 1,
            'title' => 'три богатыря',
            'year' => 2017,
            'description' => 'три богатыря',
        ],

        [
            'id' => 2,
            'title' => 'какой то фильм 1',
            'year' => 2094,
            'description' => 'какое то описание 1',
        ],

        [
            'id' => 3,
            'title' => 'какой то фильм 2',
            'year' => 2079,
            'description' => 'какое то описание 2',
        ],

        [
            'id' => 4,
            'title' => 'какой то фильм 3',
            'year' => 2011,
            'description' => 'какое то описание 3',
        ]
    ];
    #[Route('/movies', name: 'menu')]
    public function index(): Response
    {
        $movs = $this->movies;
        return $this->render('movie/index.html.twig', [
            'movies' => $movs,
        ]);
    }
    #[Route('/movies/{id}', name: 'movie', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $movie = null;
        foreach ($this->movies as $m) {
            if ($m['id'] === $id) {
                $movie = $m;
                break;
            }
        }
        return $this->render('movie/show.html.twig', [
            'movie' => $movie,
        ]);
    }
    #[Route('/movies/random', name: 'random')]
    public function random(): Response
    {
        $movie = $this->movies[array_rand($this->movies)];
        return $this->render('movie/show.html.twig', [
            'movie' => $movie,
        ]);
    }
}
