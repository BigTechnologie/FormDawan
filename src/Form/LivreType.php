<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Livre;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;
//use Symfony\Component\String\Slugger\AsciiSlugger;

class LivreType extends AbstractType
{
    public function __construct(private FormListenerFactory $listenerFactory)
    {
        
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'empty_data' => '',
                'required' => false,
                'label' => 'Titre',
                'help' => 'Le nombre de caractère maximum 255.',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Nom de l\'ouvrage.',
                    //'maxlength' => 255,
                    //'autocomplete' => 'organization'
                ]
            ])
            ->add('slug', TextType::class, [
                'required' => false
            ])
            ->add('thumbnailFile', FileType::class)
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'placeholder' => '--- Choisir une catégorie ---',
                'choice_label' => 'name',
                'required' => false
            ])
            ->add('author', TextType::class, [
                'required' => false
            ])
            ->add('publicationYear', IntegerType::class, [
        
            ])
            // ->add('createdAt', null, [
            //     'widget' => 'single_text',
            //     'empty_data' => (new \DateTime())->format('Y-m-d')
            // ])
            // ->add('updatedAt', null, [
            //     'widget' => 'single_text',
            //     'empty_data' => (new \DateTime())->format('Y-m-d')
            // ])
            ->add('genre', TextType::class, [
                'empty_data' => ''
            ])
            ->add('summary', TextareaType::class, [
                'empty_data' => ''
            ])
            ->add('publisher', TextType::class, [
                'empty_data' => ''
            ])
            ->add('language', TextType::class, [
                'empty_data' => ''
            ])
            ->add('edition', TextType::class, [
                'empty_data' => ''
            ])
            ->add('coverImage', TextType::class, [
                'required' => false,
                'empty_data' => ''
            ])
            ->addEventListener(FormEvents::PRE_SUBMIT, $this->listenerFactory->autoslug('title'))
            ->addEventListener(FormEvents::POST_SUBMIT, $this->listenerFactory->timestamps())
            /*
            ->add('save', SubmitType::class, [
                'label' => 'Envoyer'
            ])
            */
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Livre::class,
        ]);
    }
}
