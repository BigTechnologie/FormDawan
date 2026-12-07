<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TwigController extends AbstractController
{
    #[Route('/twig', name: 'twig_index')]
    public function index(): Response
    {
        $date = new \DateTime();

        $html = "<b>Hello world</b>";

        //dd($date);

        return $this->render('twig/index.html.twig', [
            'name' => 'Max',
            'date' => $date,
            'html' => $html
        ]);
    }
}
