<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/home', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
            'identifiant'=> 5
        ]);
    }
    #[Route('/hello',name:'hello')]
    public function hello(): response{
return new Response(content:"hello 3a26");
    }

#[Route('/{tel}',name:'contact')]
public function contat($tel):response{
    return $this->render('home/contact.html.twig',['telephonne'=>$tel]);
}


#[Route('/bienvenue',name:'bienvenu')]
public function show():response{
    return new Response(conetent:'bienvenue');
}



#[Route('/a/{test}',name:'apropos')]
public function apropos($test):response{
    return $this->render('home/apropos.html.twig',['a'=>$test]);
}













}
