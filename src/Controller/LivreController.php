<?php

namespace App\Controller;


use App\Repository\LivreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LivreController extends AbstractController
{
    #[Route('/livre', name: 'livre.index')]
    public function index(LivreRepository $repository, Request $request): Response
    {
        //dd($request);
        //$livres = $repository->findAll();
        //dd($livres);
        $livres = $repository->findByTitle('Le Mystère de Paris');
        dd($livres);  

        return $this->render('livre/index.html.twig', [
            'controller_name' => 'LivreController',
        ]);
    }

    #[Route('/livre/{slug}-{id}', name: 'livre.show', requirements: ['id' => '\d+', 'slug' => '[A-Za-z0-9-]+'])]
    public function show(LivreRepository $repository, string $slug, int $id): Response
    {
         $livre = $repository->find($id);
         //dd($livre);
         if(!$livre) {
            throw $this->createNotFoundException("Le livre avec l'id {$id} n'existe pas.");
         }
         if($livre->getSlug() !== $slug) {
            return $this->redirectToRoute('livre.show', ['slug' => $livre->getSlug(), 'id' => $livre->getId()]);
         }

        return $this->render('livre/show.html.twig', [
            'livre' => $livre,
        ]);
    }

    #[Route('/livre/{id}', name: 'livre.show', requirements: ['id' => '\d+', 'slug' => '[A-Za-z0-9-]+'])]
    public function edit(LivreRepository $repository, string $slug, int $id): Response
    {
         $livre = $repository->find($id);
         //dd($livre);
         if(!$livre) {
            throw $this->createNotFoundException("Le livre avec l'id {$id} n'existe pas.");
         }
         if($livre->getSlug() !== $slug) {
            return $this->redirectToRoute('livre.show', ['slug' => $livre->getSlug(), 'id' => $livre->getId()]);
         }

        return $this->render('livre/show.html.twig', [
            'livre' => $livre,
        ]);
    }
}
