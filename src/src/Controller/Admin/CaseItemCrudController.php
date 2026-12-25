<?php

namespace App\Controller\Admin;

use App\Entity\Portfolio\CaseItem;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class CaseItemCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return CaseItem::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return parent::configureCrud($crud)
            ->setEntityLabelInSingular('Case')
            ->setEntityLabelInPlural('Cases')
            ->setDefaultSort(['date' => 'DESC']);
    }

    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('title')
            ->setRequired(true)
            ->setFormTypeOption('empty_data', '');
        yield TextField::new('slug')
            ->setRequired(true)
            ->setFormTypeOption('empty_data', '')
            ->setHelp('The case is available by /cases/{slug}');
        yield DateField::new('date')->setRequired(true);
        yield AssociationField::new('tags')
            ->setRequired(false)
            ->setFormTypeOption('by_reference', false);
        yield TextareaField::new('description')->setRequired(true);
    }
}
