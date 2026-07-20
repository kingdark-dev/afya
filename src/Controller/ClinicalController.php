<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/clinique')]
class ClinicalController extends AbstractController
{
    // ====== TABLEAU DE BORD ======
    
    #[Route('/', name: 'app_clinical_dashboard')]
    #[Route('/dashboard', name: 'app_clinical_dashboard_index')]
    public function index(): Response
    {
        return $this->render('clinical/index.html.twig');
    }

    // ====== GESTION DU PERSONNEL ======
    
    #[Route('/personnel', name: 'app_clinical_staff')]
    public function staff(): Response
    {
        return $this->render('clinical/staff.html.twig');
    }

    // ====== GESTION DES MÉDECINS ======
    
    #[Route('/medecins', name: 'app_clinical_doctors')]
    public function doctors(): Response
    {
        return $this->render('clinical/doctors.html.twig');
    }

    // ====== GESTION DES CRÉNEAUX ======
    
    #[Route('/creneaux', name: 'app_clinical_slots')]
    public function slots(): Response
    {
        return $this->render('clinical/slots.html.twig');
    }

    // ====== GESTION DES PATIENTS ======
    
    #[Route('/patients', name: 'app_clinical_patients')]
    public function patients(): Response
    {
        return $this->render('clinical/patients.html.twig');
    }

    // ====== GESTION DES RENDEZ-VOUS ======
    
    #[Route('/rendez-vous', name: 'app_clinical_appointments')]
    public function appointments(): Response
    {
        return $this->render('clinical/appointments.html.twig');
    }

    // ====== GESTION DE L'HOSPITALISATION ======
    
    #[Route('/hospitalisation', name: 'app_clinical_hospitalization')]
    public function hospitalization(): Response
    {
        return $this->render('clinical/hospitalization.html.twig');
    }

    // ====== GESTION DES CHAMBRES ET LITS ======
    
    #[Route('/chambres-et-lits', name: 'app_clinical_rooms')]
    public function rooms(): Response
    {
        return $this->render('clinical/rooms.html.twig');
    }

    // ====== FACTURATION ======
    
    #[Route('/facturation', name: 'app_clinical_billing')]
    public function billing(): Response
    {
        return $this->render('clinical/billing.html.twig');
    }

    // ====== STATISTIQUES ======
    
    #[Route('/statistiques', name: 'app_clinical_stats')]
    public function stats(): Response
    {
        return $this->render('clinical/stats.html.twig');
    }

    // ====== PARAMÈTRES ======
    
    #[Route('/parametres', name: 'app_clinical_settings')]
    public function settings(): Response
    {
        return $this->render('clinical/settings.html.twig');
    }
}