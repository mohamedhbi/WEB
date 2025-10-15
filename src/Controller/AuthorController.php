<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use App\Form\AuthorType;
use App\Entity\Author;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\AuthorRepository;
use Doctrine\Persistence\ManagerRegistry;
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

        return $this->render('author/showAuthor.html.twig', [ 'author' => $author ]);
    }

#[Route(path:'/showAll',name:'showAll')]
public function showAll(AuthorRepository $repo):Response{
    $author=$repo->findAll();
    return $this->render('author/showAll.html.twig',['list'=>$author]);   
}

#[Route (path:'/addAuthor',name:'addAuthor')]
public function addAuthor(ManagerRegistry $doctrin): Response
{

    $author = new Author();
   $em=$doctrin->getManager();
   
    $author->setUserName('Victor Hugo');
    $author->setEmail('victor.hugo@gmail.com');

 
    $em->persist($author); 
    $em->flush();          

   
    return new Response('Author added successfully: ' . $author->getUserName());
}
  #[Route('/addAuthorForm', name: 'addAuthorForm')]
    public function addAuthorForm(Request $request, ManagerRegistry $doctrine): Response
    {
        $author = new Author();
        $form = $this->createForm(AuthorType::class, $author);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em = $doctrine->getManager();
            $em->persist($author);
            $em->flush();

            return $this->redirectToRoute('showAll');
        }

        return $this->render('author/addForm.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    #[Route('/author/edit/{id}', name: 'edit_author')]
public function editAuthor(int $id, Request $request, ManagerRegistry $doctrine, AuthorRepository $repo): Response
{
    
    $author = $repo->find($id);

    if (!$author) {
        throw $this->createNotFoundException('Auteur non trouvé.');
    }

    $form = $this->createForm(AuthorType::class, $author);

    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $em = $doctrine->getManager();
        $em->flush(); 

        return $this->redirectToRoute('showAll'); 
    }

    return $this->render('author/edit.html.twig', [
        'form' => $form->createView(),
        'author' => $author
    ]);
}
#[Route('/author/delete/{id}', name: 'delete_author')]
public function deleteAuthor(int $id, ManagerRegistry $doctrine): Response
{
    $em = $doctrine->getManager();
    $author = $em->getRepository(Author::class)->find($id);

    if (!$author) {
        throw $this->createNotFoundException('Auteur non trouvé.');
    }

    $em->remove($author); // Supprime l'entité
    $em->flush();         // Exécute la suppression dans la base de données

    return $this->redirectToRoute('showAll'); // Redirection vers la liste
}










}
 