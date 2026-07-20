<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class IndexController extends AbstractController
{
    #[Route('/', name: 'app_index')]
    public function index(): Response
    {
        return $this->render('index/index.html.twig');
    }

    // ====== PAGES INFORMATIVES "POUR QUI ?" ======
    
    #[Route('/pour-les-patients', name: 'app_for_patients')]
    public function forPatients(): Response
    {
        return $this->render('for/patients.html.twig');
    }

    #[Route('/pour-les-cliniques', name: 'app_for_clinics')]
    public function forClinics(): Response
    {
        return $this->render('for/cliniques.html.twig');
    }

    #[Route('/pour-les-medecins', name: 'app_for_doctors')]
    public function forDoctors(): Response
    {
        return $this->render('for/medecins.html.twig');
    }

    #[Route('/a-propos', name: 'app_about')]
    public function about(): Response
    {
        return $this->render('about/index.html.twig');
    }
}