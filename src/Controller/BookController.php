<?php

namespace App\Controller;

use App\Entity\Book;
use App\Form\BookType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class BookController extends AbstractController
{
    #[Route('/addBook', name: 'add_book')]
    public function addBook(Request $request, EntityManagerInterface $em): Response
    {
        $book = new Book();
        
        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            
            // LOGIQUE 1 : L'attribut published est initialisé à True (même s'il est déjà mis dans le constructeur/par défaut)
            $book->setPublished(true); 

            // LOGIQUE 2 : Incrémenter nb_books de l'auteur
            $author = $book->getAuthor();
            if ($author) {
                $currentNbBooks = $author->getNbBooks() ?? 0;
                $author->setNbBooks($currentNbBooks + 1);
                
                // Persister l'auteur pour enregistrer le compteur mis à jour
                $em->persist($author);
            }

            // Persister et flusher le nouveau livre
            $em->persist($book);
            $em->flush();

            $this->addFlash('success', 'Livre ajouté avec succès et le compteur de livres de l\'auteur a été mis à jour.');
            return $this->redirectToRoute('add_book');
        }

        return $this->render('book/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
