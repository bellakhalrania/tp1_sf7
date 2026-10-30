<?php

namespace App\Controller;

use App\Entity\Article;
use App\Entity\Categorie;
use App\Form\ArticleType;
use App\Form\CategorieType;
use App\Repository\ArticleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

class IndexController extends AbstractController
{
#[Route('/', name: 'article_list', methods: ['GET'])]
public function home(ArticleRepository $articleRepository): Response
{
    $articles = $articleRepository->findAll();

    return $this->render('articles/index.html.twig', [
        'articles' => $articles,
    ]);
}

#[Route('/article/save', name: 'addArticle', methods: ['GET'])]
public function save(EntityManagerInterface $em): Response
{
    $article = new Article();
    $article->setNom('Article 4');
    $article->setPrix(1004);

    $em->persist($article);
    $em->flush();

    return new Response('Article enregistré avec id ' . $article->getId());
}

#[Route('/article/new', name: 'new_article', methods: ['GET', 'POST'])]
public function new(Request $request, EntityManagerInterface $em, SluggerInterface $slugger): Response
{
    $article = new Article();
    $form = $this->createForm(ArticleType::class, $article);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $this->uploadPhoto($article, $form, $slugger);
        $em->persist($article);
        $em->flush();

        return $this->redirectToRoute('article_list');
    }

    return $this->render('articles/new.html.twig', [
        'form' => $form->createView(),
    ]);
}

#[Route('/article/{id}', name: 'article_show', requirements: ['id' => '\d+'], methods: ['GET'])]
public function show(Article $article): Response
{
    return $this->render('articles/show.html.twig', [
        'article' => $article,
    ]);
}

#[Route('/article/edit/{id}', name: 'edit_article', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
public function edit(Request $request, Article $article, EntityManagerInterface $em, SluggerInterface $slugger): Response
{
    $form = $this->createForm(ArticleType::class, $article);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $this->uploadPhoto($article, $form, $slugger);
        $em->flush();

        return $this->redirectToRoute('article_list');
    }

    return $this->render('articles/edit.html.twig', [
        'form' => $form->createView(),
    ]);
}

#[Route('/article/delete/{id}', name: 'delete_article', requirements: ['id' => '\d+'], methods: ['POST'])]
public function delete(Request $request, Article $article, EntityManagerInterface $em): Response
{
    if (!$this->isCsrfTokenValid('delete' . $article->getId(), $request->request->get('_token'))) {
        throw $this->createAccessDeniedException('Token CSRF invalide.');
    }

    $em->remove($article);
    $em->flush();

    return $this->redirectToRoute('article_list');
}

#[Route('/categorie/new', name: 'new_categorie', methods: ['GET', 'POST'])]
public function newCategorie(Request $request, EntityManagerInterface $entityManager): Response
{
    $categorie = new Categorie();
    $form = $this->createForm(CategorieType::class, $categorie);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $entityManager->persist($categorie);
        $entityManager->flush();

        return $this->redirectToRoute('article_list');
    }

    return $this->render('categories/newCategorie.html.twig', [
        'form' => $form->createView(),
    ]);
}

private function uploadPhoto(Article $article, FormInterface $form, SluggerInterface $slugger): void
{
    /** @var UploadedFile|null $photoFile */
    $photoFile = $form->get('photo')->getData();

    if ($photoFile) {
        $filename = pathinfo($photoFile->getClientOriginalName(), PATHINFO_FILENAME);
        $safeName = $slugger->slug($filename);
        $newFilename = $safeName . '-' . uniqid() . '.' . $photoFile->guessExtension();

        try {
            $photoFile->move(
                $this->getParameter('photos_directory'),
                $newFilename
            );
            $article->setPhotoFilename($newFilename);
        } catch (FileException $e) {
            $this->addFlash('danger', "Erreur lors de l'envoi de l'image");
        }
    }
}
}
