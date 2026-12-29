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
        $diatomTaxa = $taxonRepository->howManyDiatomTaxa();

        $photoRepository = $em->getRepository(Photo::class);
        $diatomPhotos = $photoRepository->howManyDiatomPhotos();

        $taxonRepository = $em->getRepository(Taxon::class);
        $ebridianTaxa = $taxonRepository->howManyEbridianTaxa();

        $taxonRepository = $em->getRepository(Taxon::class);
        $silicoflagellateTaxa = $taxonRepository->howManySilicoflagellateTaxa();

        $photoRepository = $em->getRepository(Photo::class);
        $otherSilicofossilPhotos = $photoRepository->howManyOtherSilicofossilPhotos();

        // $updateRepository = $em->getRepository(Update::class);
        // $updates = $updateRepository->findBy([], [
        //     'id' => 'DESC'
        // ], 3);

        $year = date('Y');

        return $this->render('atlas_homepage/index.html.twig', [
            'controller_name' => 'AtlasHomepageController',
            'diatom_taxa' => $diatomTaxa,
            'diatom_photos' => $diatomPhotos,
            'ebridian_taxa' => $ebridianTaxa,
            'silicoflagellate_taxa' => $silicoflagellateTaxa,
            'other_silicofossil_photos' => $otherSilicofossilPhotos,
            // 'updates' => $updates,
            'year' => $year
        ]);
    }
}
