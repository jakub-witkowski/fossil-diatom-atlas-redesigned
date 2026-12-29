<?php

namespace App\Controller;

use App\Entity\Genus;
use App\Entity\Photo;
use App\Entity\Taxon;
use App\Entity\Update;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AtlasHomepageController extends AbstractController
{
    #[Route('/', name: 'app_atlas_homepage', methods: 'GET')]
    public function index(EntityManagerInterface $em): Response
    {
        $taxonRepository = $em->getRepository(Taxon::class);
        $taxa = $taxonRepository->howManyDiatomTaxa();

        $generaRepository = $em->getRepository(Genus::class);
        $genera = $generaRepository->count();

        $photoRepository = $em->getRepository(Photo::class);
        $diatomPhotos = $photoRepository->howManyDiatomPhotos();

        // $updateRepository = $em->getRepository(Update::class);
        // $updates = $updateRepository->findBy([], [
        //     'id' => 'DESC'
        // ], 3);

        $year = date('Y');

        return $this->render('atlas_homepage/index.html.twig', [
            'controller_name' => 'AtlasHomepageController',
            'taxa' => $taxa,
            'genera' => $genera,
            'diatomPhotos' => $diatomPhotos,
            // 'updates' => $updates,
            'year' => $year
        ]);
    }
}
