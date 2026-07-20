<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/medecin')]
class MedecinController extends AbstractController
{
    // ====== TABLEAU DE BORD ======
    
    #[Route('/', name: 'app_medecin_dashboard')]
    #[Route('/dashboard', name: 'app_medecin_dashboard_index')]
    public function index(): Response
    {
        return $this->render('medecin/index.html.twig');
    }

    // ====== GESTION DES CRÉNEAUX ======
    
    #[Route('/creneaux', name: 'app_medecin_slots')]
    public function slots(): Response
    {
        return $this->render('medecin/slots.html.twig');
    }

    // ====== GESTION DES RENDEZ-VOUS ======
    
    #[Route('/rendez-vous', name: 'app_medecin_appointments')]
    public function appointments(): Response
    {
        return $this->render('medecin/appointments.html.twig');
    }

    // ====== GESTION DES PATIENTS ======
    
    #[Route('/patients', name: 'app_medecin_patients')]
    public function patients(): Response
    {
        return $this->render('medecin/patients.html.twig');
    }

    // ====== GESTION DES HOSPITALISATIONS ======
    
    #[Route('/hospitalisations', name: 'app_medecin_hospitalizations')]
    public function hospitalizations(): Response
    {
        return $this->render('medecin/hospitalizations.html.twig');
    }

    // ====== DOSSIERS MÉDICAUX ======
    
    #[Route('/dossiers', name: 'app_medecin_records')]
    public function records(): Response
    {
        return $this->render('medecin/records.html.twig');
    }

    // ====== PRESCRIPTIONS ======
    
    #[Route('/prescriptions', name: 'app_medecin_prescriptions')]
    public function prescriptions(): Response
    {
        return $this->render('medecin/prescriptions.html.twig');
    }

     // ====== Communication ======
    
    #[Route('/messages', name: 'app_medecin_messages')]
    public function messages(): Response
    {
        return $this->render('medecin/messages.html.twig');
    }

     // ====== Teleconsultation ======
    
    #[Route('/teleconsultations', name: 'app_medecin_teleconsultations')]
    public function teleconsultations(): Response
    {
        return $this->render('medecin/teleconsultations.html.twig');
    }

    // ====== PARAMÈTRES ======
    
    #[Route('/parametres', name: 'app_medecin_settings')]
    public function settings(): Response
    {
        return $this->render('medecin/settings.html.twig');
    }

    // ====== STATISTIQUES ======
    
    #[Route('/statistiques', name: 'app_medecin_stats')]
    public function stats(): Response
    {
        return $this->render('medecin/stats.html.twig');
    }
}