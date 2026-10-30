<?php

namespace App\Form;

use App\Entity\Article;
use App\Entity\Categorie;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class ArticleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
       $builder
           ->add('Nom', TextType::class, [
               'label' => 'Nom',
               'required' => true,
           ])
           ->add('Prix', NumberType::class, [
               'label' => 'Prix',
               'required' => true,
               'html5' => true,
           ])
           ->add('categorie', EntityType::class, [
               'class' => Categorie::class,
               'choice_label' => 'titre',
               'label' => 'Catégorie',
               'required' => false,
           ])
           ->add('photo', FileType::class, [
               'label' => 'Photo',
               'mapped' => false,
               'required' => false,
               'attr' => [
        'accept' => 'image/jpeg,image/png,image/webp',
    ],
               'constraints' => [
                   new File([
                       'maxSize' => '2M',
                       'mimeTypes' => ['image/jpeg', 'image/png', 'image/webp'],
                       'mimeTypesMessage' => 'Veuillez envoyer une image valide (jpg, png, webp)',
                   ]),
               ],
           ])
       ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
       $resolver->setDefaults([
           'data_class' => Article::class,
       ]);
    }
}
