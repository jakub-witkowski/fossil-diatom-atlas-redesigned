<?php
namespace App\Form;

use App\Entity\GenusList;
use App\Entity\Taxon;
//use App\Entity\Species;
//use App\Entity\Genus;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\QueryBuilder;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;

class SelectTaxonFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options) : void
    {
        $builder
            ->add('taxon', EntityType::class, [
                'class' => GenusList::class,
                'choice_label' => 'genusName',
                'query_builder' => function (EntityRepository $er): QueryBuilder {
                    return $er->createQueryBuilder('gl')
                        ->orderBy('gl.genusName', 'ASC');
                },
                'label' => 'Taxon name:',
                'placeholder' => 'Select taxon...',
//                'autocomplete' => false,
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
