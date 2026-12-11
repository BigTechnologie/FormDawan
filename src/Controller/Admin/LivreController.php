<?php

namespace App\Controller\Admin;

use App\Entity\Livre;
use App\Entity\User;
use App\Form\LivreType;
use App\Repository\LivreRepository;
use App\Security\Voter\GenericVoter;
//use App\Security\Voter\LivreVoter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Contracts\Cache\ItemInterface;
use Symfony\Contracts\Cache\TagAwareCacheInterface;

#[Route('/admin', name: 'admin.livre.')]
//#[IsGranted('ROLE_ADMIN')]
final class LivreController extends AbstractController
{
    public function __construct(
        #[Autowire(service: 'cache.livre_pool')] private TagAwareCacheInterface $cache
    )
    {
        $this->cache = $cache;
    }

    #[Route(name: 'index')]
    public function index(
        LivreRepository $repository, 
        Request $request, 
        Security $security,
        ): Response
    {
        $user = $security->getUser() ;
        if(!$user instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        $page = $request->query->getInt('page', 1);
        $canListAll = $security->isGranted(GenericVoter::LIST_ALL);
        $userId = $canListAll ? 'all' : $user->getId();

        //Construction d'une clé de cache unique par utilisateur/page/droit
        $cacheKey = sprintf('livres_list_%s_page_%d', $userId, $page);

        $livres = $this->cache->get($cacheKey, function (ItemInterface $item) use ($repository, $page, $canListAll, $user){
            $item->expiresAfter(60);

            $item->tag('livres_list');

            return $repository->paginatelivres($page, $canListAll ? null : $user->getId());
        });

        return $this->render('admin/livre/index.html.twig', [
            'livres' => $livres,
        ]);
    }

    #[Route('/livre/{slug}-{id}', name: 'show', requirements: ['id' => '\d+', 'slug' => '[A-Za-z0-9-]+'])]
    public function show(LivreRepository $repository, string $slug, int $id): Response
    {
         $livre = $repository->find($id);
         //dd($livre);
         if(!$livre) {
            throw $this->createNotFoundException("Le livre avec l'id {$id} n'existe pas.");
         }
         if($livre->getSlug() !== $slug) {
            return $this->redirectToRoute('admin.livre.show', ['slug' => $livre->getSlug(), 'id' => $livre->getId()]);
         }

        return $this->render('admin/livre/show.html.twig', [
            'livre' => $livre,
        ]);
    }

    #[Route('/livre/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    //#[IsGranted(LivreVoter::EDIT, subject: 'livre', message: "Accès refusé", statusCode: 404)]
    public function edit(Livre $livre, Request $request, EntityManagerInterface $em): Response
    {
        try {
            $this->denyAccessUnlessGranted(GenericVoter::EDIT, $livre);
        } catch (AccessDeniedException $e) {
            $this->addFlash('danger', "Vous n'avez pas la paermission de modifier ce livre.");

            return $this->redirectToRoute('home');
        }

        //dd($livre);
        $form = $this->createForm(LivreType::class, $livre);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->cache->invalidateTags(['livres_list']);

            $this->addFlash('success', 'Le livre a bien été modifié');
            return $this->redirectToRoute('admin.livre.index');
        }

        return $this->render('admin/livre/form.html.twig', [
            'livre' => $livre,
            'form' => $form
        ]);
    }

    #[Route('/livre/create', name: 'create')]
    public function create(Request $request, EntityManagerInterface $em)
    {
        $livre = new Livre();
        $form = $this->createForm(LivreType::class, $livre);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {
            $em->persist($livre);
            $em->flush();

            $this->addFlash('success', 'Le livre a bien été créé');
            return $this->redirectToRoute('admin.livre.index');
        }

        return $this->render('admin/livre/form.html.twig', [
            'form' => $form,
            'livre' => $livre
        ]);
    }

    #[Route('/livre/{id}/delete', name: 'delete', methods: ['DELETE'])]
    public function remove(Livre $livre, EntityManagerInterface $em)
    {
        $em->remove($livre);
        $em->flush();
        $this->addFlash('success', 'Le livre a bien été supprimé');
        return $this->redirectToRoute('admin.livre.index');
    }

    /*

    #[Route(name: 'index')]
    public function index(
        LivreRepository $repository, 
        Request $request, 
        Security $security,
        CacheInterface $cache,
        ): Response
    {
        $user = $security->getUser() ;
        if(!$user instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        $page = $request->query->getInt('page', 1);
        $canListAll = $security->isGranted(GenericVoter::LIST_ALL);
        $userId = $canListAll ? 'all' : $user->getId();

        //Construction d'une clé de cache unique par utilisateur/page/droit
        $cacheKey = sprintf('livres_list_%s_page_%d', $userId, $page);

        $livres = $cache->get($cacheKey, function (ItemInterface $item) use ($repository, $page, $canListAll, $user){
            $item->expiresAfter(60);

            return $repository->paginatelivres($page, $canListAll ? null : $user->getId());
        });

        return $this->render('admin/livre/index.html.twig', [
            'livres' => $livres,
        ]);
    }

    */


}
