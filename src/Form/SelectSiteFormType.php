<?php
namespace App\Form;

use App\Entity\GenusList;
use App\Entity\Site;
use App\Entity\Taxon;
//use App\Entity\Species;
//use App\Entity\Genus;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\QueryBuilder;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;

class SelectSiteFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options) : void
    {
        $builder
            ->add('name', EntityType::class, [
                'class' => Site::class,
                'choice_label' => 'printSiteInfo',
                'query_builder' => function (EntityRepository $er): QueryBuilder {
                    return $er->createQueryBuilder('s');
//                        ->select('s.id');
//                        ->orderBy('s.nameOrNumberPrimary', 'ASC');
                },
                'label' => 'Site name:',
                'placeholder' => 'Select Site...',
            ])
        ;
    }
    public function configureOptions(OptionsResolver $resolver) : void
    {
        $resolver->setDefaults([
            'data_class' => Taxon::class
        ]);
    }
}
