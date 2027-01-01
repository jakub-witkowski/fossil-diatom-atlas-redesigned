<?php

namespace App\Controller;

use App\Form\SelectTaxonFormType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TaxaListController extends AbstractController
{
    #[Route('/taxa-list', name: 'app_taxa_list', methods: 'GET')]
    public function index(): Response
    {
        $form = $this->createForm(SelectTaxonFormType::class);
        $year = date('Y');

        return $this->render('taxa_list/index.html.twig', [
            'form' => $form->createView(),
            'year'=>$year
        ]);
    }
}
