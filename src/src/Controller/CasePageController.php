<?php

namespace App\Controller;

use App\Entity\Portfolio\CaseItem;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/cases/{slug}', name: 'app_case_page')]
class CasePageController extends AbstractController
{
    public function __invoke(#[MapEntity(mapping: ['slug' => 'slug'])] ?CaseItem $case): Response
    {
        if (!$case) {
            throw new NotFoundHttpException('The case not found');
        }

        return $this->render('site/case_page/case_page.html.twig', ['case' => $case]);
    }
}
