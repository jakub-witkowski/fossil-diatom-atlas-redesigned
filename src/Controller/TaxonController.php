<?php

namespace App\Controller;

use App\Repository\PhotoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TaxonController extends AbstractController
{
    #[Route('/taxon/{genus}', name: 'app_taxon', methods: 'GET')]
    public function index(PhotoRepository $photoRepository, string $taxon): Response
    {
        $photos = $photoRepository->findPhotosByTaxon($taxon);

        if (!$photos) {
            throw $this->createNotFoundException('Taxon not found');
        }

        return $this->render('taxon/index.html.twig', [
            'controller_name' => 'TaxonController',
            'photos' => $photos,
            'taxon' => $taxon,
        ]);
    }
}
