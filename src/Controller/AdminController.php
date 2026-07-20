<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin')]
class AdminController extends AbstractController
{
    // ====== TABLEAU DE BORD ======
    
    #[Route('/', name: 'app_admin_dashboard')]
    #[Route('/dashboard', name: 'app_admin_dashboard_index')]
    public function index(): Response
    {
        return $this->render('admin/index.html.twig');
    }

    // ====== GESTION CLINIQUES ======
    
    #[Route('/cliniques', name: 'app_admin_clinics')]
    public function clinics(): Response
    {
        return $this->render('admin/cliniques.html.twig');
    }

    // ====== GESTION MÉDECINS ======
    
    #[Route('/medecins', name: 'app_admin_doctors')]
    public function doctors(): Response
    {
        return $this->render('admin/doctors.html.twig');
    }

    // ====== GESTION PATIENTS ======
    
    #[Route('/patients', name: 'app_admin_patients')]
    public function patients(): Response
    {
        return $this->render('admin/patients.html.twig');
    }

    // ====== GESTION DES DEMANDES ======
    
    #[Route('/demandes', name: 'app_admin_requests')]
    public function requests(): Response
    {
        return $this->render('admin/demandes.html.twig');
    }

    // ====== PARAMÈTRES ======
    
    #[Route('/parametres', name: 'app_admin_settings')]
    public function settings(): Response
    {
        return $this->render('admin/settings.html.twig');
    }

    // ====== NOTIFICATIONS ======
    
    #[Route('/notifications', name: 'app_admin_notifications')]
    public function notifications(): Response
    {
        return $this->render('admin/notifications.html.twig');
    }
}