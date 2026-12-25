<?php

namespace App\Form;

use App\DTO\CaseFilter;
use App\Entity\Portfolio\CaseTag;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\QueryBuilder;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CaseFilterFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('dateFrom', DateType::class, [
                'label' => 'Date from',
                'required' => false,
                'input' => 'datetime_immutable',
            ])
            ->add('dateTo', DateType::class, [
                'label' => 'Date to',
                'required' => false,
                'input' => 'datetime_immutable',
            ])
            ->add('tags', EntityType::class, [
                'class' => CaseTag::class,
                'query_builder' => static fn (EntityRepository $repository): QueryBuilder => $repository
                    ->createQueryBuilder('t')
                    ->orderBy('t.title', 'ASC'),
                'label' => 'Tags',
                'required' => false,
                'multiple' => true,
                'expanded' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CaseFilter::class,
            'method' => 'GET',
            'csrf_protection' => false,
            // the query string can contain other parameters, e.g. "page"
            'allow_extra_fields' => true,
        ]);
    }

    public function getBlockPrefix(): string
    {
        // keeps the query parameters short: "dateFrom" instead of "case_filter_form[dateFrom]"
        return '';
    }
}
