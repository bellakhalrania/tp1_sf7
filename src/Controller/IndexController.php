<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Article;
use App\Repository\ArticleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class IndexController extends AbstractController
{
    #[Route('/', name: 'article_list')]
    public function home(ArticleRepository $articleRepository): Response
    {
    //récupérer tous les articles de la table article de la BD
    //et les mettre dans le tableau $articles
    $articles = $articleRepository->findAll();

    return $this->render( 'articles/index.html.twig',
                         ['articles'=> $articles]   );
    }

    #[Route('/article/save', name: 'addArticle')]
    public function save(EntityManagerInterface $em) : Response
    {
    $article = new Article() ;
    $article->setNom('Article 4');
    $article->setPrix(1004);

    $em->getRepository(Article::class);
    $em->persist($article);
    $em->flush();

    return new Response('Article enregistré avec id ' . $article->getId());
    }
    #[Route('/article/{id}', name: 'article_show', requirements: ['id' => '\d+'])]
public function show(int $id, ArticleRepository $articleRepository): Response
{
    $article = $articleRepository->find($id);

    if (!$article) {
        throw $this->createNotFoundException('Article introuvable.');
    }

    return $this->render( 'articles/show.html.twig',
                         array('article' => $article) );
}
#[Route('/article/edit/{id}', name: 'edit_article', methods: ["GET", "POST"], requirements: ['id' => '\d+'])]
public function edit(Request $request, int $id, ArticleRepository $articleRepository, EntityManagerInterface $em): Response
{
    $article = $articleRepository->find($id);

    if (!$article) {
        throw $this->createNotFoundException('Article introuvable.');
    }
    $form = $this->createFormBuilder($article)
        ->add('nom', TextType::class)
        ->add('prix', TextType::class)
        ->add('save', SubmitType::class, array('label' => 'Modifier'))
        ->getForm();

    $form->handleRequest($request);
    if($form->isSubmitted() && $form->isValid()) {
        $em->flush();
        return $this->redirectToRoute('article_list');
    }

    return $this->render( 'articles/edit.html.twig',
                         ['form' => $form->createView()] );
}
#[Route('/article/delete/{id}', name: 'delete_article', methods: ['POST'], requirements: ['id' => '\d+'])]
public function delete(Request $request, int $id, ArticleRepository $articleRepository, EntityManagerInterface $em): Response
{
    if (!$this->isCsrfTokenValid('delete'.$id, $request->request->get('_token'))) {
        throw $this->createAccessDeniedException('Token CSRF invalide.');
    }

    $article = $articleRepository->find($id);

    if (!$article) {
        throw $this->createNotFoundException('Article introuvable.');
    }

    $em->remove($article);
    $em->flush();

    return $this->redirectToRoute('article_list');
}
    #[Route('/article/new', name: 'new_article', methods: ["GET", "POST"])]
public function new(Request $request, EntityManagerInterface $em): Response {
    $article = new Article();
    $form = $this->createFormBuilder($article)
        ->add('nom', TextType::class)
        ->add('prix', TextType::class)
        ->add('save', SubmitType::class, array( 'label' => 'Créer' ))
        ->getForm();

    $form->handleRequest($request);
    if($form->isSubmitted() && $form->isValid()) {
        $article = $form->getData();

        $em->getRepository(Article::class);
        $em->persist($article);
        $em->flush();
        return $this->redirectToRoute('article_list');
    }
    return $this->render( 'articles/new.html.twig',
                         ['form' => $form->createView()]  );
}
}