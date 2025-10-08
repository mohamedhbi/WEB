<?php

namespace App\Controller;
use App\Repository\AuthorRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AuthorController extends AbstractController
{
    // Page de la liste des auteurs
    #[Route('/authors', name: 'app_authors')]
    public function listAuthors(): Response
    {
        $authors = [
            1 => [
                'id' => 1,
                'picture' => '/images/Victor-Hugo.jpg',
                'username' => 'Victor Hugo',
                'email' => 'victor.hugo@gmail.com',
                'nb_books' => 100
            ],
            2 => [
                'id' => 2,
                'picture' => '/images/william-shakespeare.jpg',
                'username' => 'William Shakespeare',
                'email' => 'william.shakespeare@gmail.com',
                'nb_books' => 200
            ],
            3 => [
                'id' => 3,
                'picture' => '/images/Taha-Hussein.jpg',
                'username' => 'Taha Hussein',
                'email' => 'taha.hussein@gmail.com',
                'nb_books' => 300
            ],
        ];

        return $this->render('author/list.html.twig', [
            'authors' => $authors
        ]);
    }

    // Page des détails d'un auteur
    #[Route('/author/{id}', name: 'author_details', requirements: ['id' => '\d+'])]
    public function authorDetails(int $id): Response
    {
        $authors = [
            1 => [
                'id' => 1,
                'picture' => '/images/Victor-Hugo.jpg',
                'username' => 'Victor Hugo',
                'email' => 'victor.hugo@gmail.com',
                'nb_books' => 100
            ],
            2 => [
                'id' => 2,
                'picture' => '/images/william-shakespeare.jpg',
                'username' => 'William Shakespeare',
                'email' => 'william.shakespeare@gmail.com',
                'nb_books' => 200
            ],
            3 => [
                'id' => 3,
                'picture' => '/images/Taha-Hussein.jpg',
                'username' => 'Taha Hussein',
                'email' => 'taha.hussein@gmail.com',
                'nb_books' => 300
            ],
        ];

        if (!isset($authors[$id])) {
            throw $this->createNotFoundException('Auteur non trouvé.');
        }

        $author = $authors[$id];

        return $this->render('author/showAuthor.html.twig', [
            'author' => $author
        ]);
    }

#[Route(path:'/showAll',name:'showAll')]
public function showAll(AuthorRepository $repo):Response{
    $author=$repo->findAll();
    return $this->render('author/showAll.html.twig',['list'=>$author]);

    
}










}
