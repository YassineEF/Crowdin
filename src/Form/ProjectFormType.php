<?php

namespace App\Form;

use App\Entity\Languages;
use App\Entity\Project;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProjectFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name_project',TextType::class, [
                'label' => 'Project Name',
                'attr' => ['class' => 'w-full rounded mb-3 indent-1.5 h-8']
            ])
            // ->add('created_at')
            // ->add('user')
            ->add('language', EntityType::class, [
                'label' => 'Original Language',
                'class' => Languages::class,
                'required' => true,
                'label_attr' => ['class' => 'font-medium '],
                'attr' => ['class' => 'w-full rounded mb-3 indent-1.5 h-8']
            ])
            ->add('languages', EntityType::class, [
                'mapped' => false,
                'label' => 'Langugaes To Translate',
                'class' => Languages::class,
                'required' => true,
                'multiple' => true,
                'label_attr' => ['class' => 'font-medium text-gray-700'],
            ]);
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Project::class,
        ]);
    }
}
