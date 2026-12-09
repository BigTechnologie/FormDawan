<?php

namespace App\Controller;

//use App\Entity\User;
use App\Repository\LivreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(Request $request, LivreRepository $rep, UserPasswordHasherInterface $hasher, EntityManagerInterface $em): Response
    {
        //return new Response('Hello Dawan');
        //return new Response('Bonjour '.$request->query->get('name'));
        // Créer un faux utilisateur
        // $user = new User();
        // $user->setEmail('user@dawan.fr')
        //     ->setUsername('user')
        //     ->setPassword($hasher->hashPassword($user, 'admin'))
        //     ->setRoles(["ROLE_USER"]);
        // $em->persist($user);
        // $em->flush();
        
        $livres = $rep->findAll();

        return $this->render('home/index.html.twig', [
            'livres' => $livres,
        ]);
    }
}
