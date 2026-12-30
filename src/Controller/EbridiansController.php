<?php

namespace App\Controller;

use App\Repository\PhotoRepository;
use Pagerfanta\Doctrine\ORM\QueryAdapter;
use Pagerfanta\Pagerfanta;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class EbridiansController extends AbstractController
{
    #[Route('/ebridians', name: 'app_ebridians', methods: 'GET')]
    public function index(PhotoRepository $photoRepository, Request $request): Response
    {
        $queryBuilder = $photoRepository->sortEbridianPhotosByTaxon();
        $adapter = new QueryAdapter($queryBuilder);

        $pagerfanta = Pagerfanta::createForCurrentPageWithMaxPerPage(
            $adapter,
            $request->query->get('page', 1),
            6
        );

        $year = date('Y');

        return $this->render('ebridians/index.html.twig', [
            'controller_name' => 'EbridianController',
            'year' => $year,
            'pager' => $pagerfanta,
        ]);
    }
}
