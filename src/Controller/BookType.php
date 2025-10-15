<?php

namespace App\Form;

use App\Entity\Book;
use App\Entity\Author;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BookType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            // ASSUREZ-VOUS QUE CE CHAMP EST PRÉSENT DANS VOTRE FICHIER BookType.php
            ->add('ref', TextType::class, [
                'label' => 'Ref',
                'attr' => ['placeholder' => 'Enter unique reference']
            ])
            ->add('title', TextType::class, [
                'label' => 'Title',
            ])
            // Assurez-vous que ce champ est présent aussi
            ->add('publicationDate', DateType::class, [
                'label' => 'Publication date',
                'widget' => 'choice',
                'format' => 'dd MMMM yyyy',
                'years' => range(2000, date('Y')),
            ])
            ->add('category', ChoiceType::class, [
                'choices' => [
                    'Science-Fiction' => 'Science-Fiction',
                    'Mystery' => 'Mystery',
                    'Autobiography' => 'Autobiography', 
                ],
                'label' => 'Category',
                'placeholder' => 'Select a category',
            ])
            ->add('author', EntityType::class, [
                'class' => Author::class,
                // CORRECTION : Utilisation de 'username' à la place de 'fullName'
                'choice_label' => 'username',
                'placeholder' => 'Select an author',
                'label' => 'Author',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Book::class,
        ]);
    }
}
