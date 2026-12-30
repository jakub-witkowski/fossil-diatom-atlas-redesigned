<?php
namespace App\Form;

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
            ->add('name', EntityType::class, [
                'class' => Taxon::class,
                'choice_label' => 'displayedName',
                'query_builder' => function (EntityRepository $er): QueryBuilder {
                    return $er->createQueryBuilder('t')
//                        ->join('t.genus', 'g')
                        ->orderBy('t.displayedName', 'ASC');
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
