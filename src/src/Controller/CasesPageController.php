<?php

namespace App\Controller;

use App\DTO\CaseFilter;
use App\Form\CaseFilterFormType;
use App\Repository\Portfolio\CaseItemRepository;
use App\Service\PaginationService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/cases', name: 'app_cases_page')]
class CasesPageController extends AbstractController
{
    public function __construct(
        private readonly CaseItemRepository $caseItemRepository,
        private readonly PaginationService $paginationService,
    ) {
    }

    public function __invoke(Request $request): Response
    {
        $filter = new CaseFilter();
        $filterForm = $this->createForm(CaseFilterFormType::class, $filter);
        $filterForm->handleRequest($request);

        $page = max(1, $request->query->getInt('page', 1));
        $cases = $this->caseItemRepository->findByFilterOnPage($filter, $page);

        $casesCount = $this->caseItemRepository->getCountByFilter($filter);
        $pagination = $this->paginationService->getPaginationDataForPage($page, $casesCount);

        return $this->render('site/cases_page/cases_page.html.twig', [
            'cases' => $cases,
            'filterForm' => $filterForm,
            'pagination' => $pagination,
            'page' => $page,
        ]);
    }
}
