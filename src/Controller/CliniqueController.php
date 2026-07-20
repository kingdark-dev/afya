<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/clinique')]
class CliniqueController extends AbstractController
{
    // ====== INSCRIPTION D'UNE CLINIQUE (DOIT ÊTRE AVANT /{id}) ======
    
    #[Route('/inscrire', name: 'app_register_clinic')]
    public function register(): Response
    {
        return $this->render('register/clinique.html.twig');
    }

    // ====== TRAITEMENT DE L'INSCRIPTION ======
    
    #[Route('/inscrire/traitement', name: 'app_register_clinic_submit', methods: ['POST'])]
    public function registerSubmit(): Response
    {
        // Logique d'inscription à ajouter plus tard
        return $this->redirectToRoute('app_clinics');
    }

    // ====== ANNUAIRE DES CLINIQUES ======
    
    #[Route('/liste', name: 'app_clinics')]
    #[Route('/', name: 'app_clinics_index')]
    public function index(): Response
    {
        // Données fictives des cliniques
        $clinics = [
            [
                'id' => 1,
                'name' => 'Clinique de Moroni',
                'address' => 'Rue de la Liberté, Moroni',
                'city' => 'Moroni',
                'island' => 'Grande Comore',
                'phone' => '+269 123 45 67',
                'email' => 'contact@clinique-moroni.com',
                'specialties' => ['Généraliste', 'Cardiologie', 'Pédiatrie'],
                'rating' => 5,
                'reviews' => 42,
                'image' => 'clinique-moroni.jpg'
            ],
            [
                'id' => 2,
                'name' => 'Centre Médical d\'Anjouan',
                'address' => 'Avenue des Comores, Mutsamudu',
                'city' => 'Mutsamudu',
                'island' => 'Anjouan',
                'phone' => '+269 98 76 54',
                'email' => 'contact@cm-anjouan.com',
                'specialties' => ['Pédiatrie', 'Gynécologie', 'Urgences'],
                'rating' => 4,
                'reviews' => 28,
                'image' => 'cm-anjouan.jpg'
            ],
            [
                'id' => 3,
                'name' => 'Clinique Internationale',
                'address' => 'Boulevard des Îles, Moroni',
                'city' => 'Moroni',
                'island' => 'Grande Comore',
                'phone' => '+269 45 67 89',
                'email' => 'info@clinique-internationale.com',
                'specialties' => ['Cardiologie', 'Dermatologie', 'Ophtalmologie'],
                'rating' => 5,
                'reviews' => 56,
                'image' => 'clinique-internationale.jpg'
            ],
            [
                'id' => 4,
                'name' => 'Polyclinique des Comores',
                'address' => 'Route Nationale 1, Moroni',
                'city' => 'Moroni',
                'island' => 'Grande Comore',
                'phone' => '+269 12 34 56',
                'email' => 'contact@polyclinique-comores.com',
                'specialties' => ['Gynécologie', 'Maternité', 'Pédiatrie'],
                'rating' => 4,
                'reviews' => 34,
                'image' => 'polyclinique-comores.jpg'
            ],
            [
                'id' => 5,
                'name' => 'Centre de Santé de Mohéli',
                'address' => 'Fomboni, Mohéli',
                'city' => 'Fomboni',
                'island' => 'Mohéli',
                'phone' => '+269 76 54 32',
                'email' => 'contact@cs-moheli.com',
                'specialties' => ['Généraliste', 'Pédiatrie', 'Urgences'],
                'rating' => 4,
                'reviews' => 18,
                'image' => 'cs-moheli.jpg'
            ],
        ];

        return $this->render('clinics/index.html.twig', [
            'clinics' => $clinics,
        ]);
    }

    // ====== DETAIL D'UNE CLINIQUE (DOIT ÊTRE APRÈS /inscrire) ======
    
    #[Route('/{id}', name: 'app_clinic_detail')]
    public function detail($id): Response
    {
        // Données fictives pour une clinique
        $clinic = [
            'id' => $id,
            'name' => 'Clinique de Moroni',
            'address' => 'Rue de la Liberté, Moroni',
            'city' => 'Moroni',
            'island' => 'Grande Comore',
            'phone' => '+269 123 45 67',
            'email' => 'contact@clinique-moroni.com',
            'website' => 'www.clinique-moroni.com',
            'specialties' => ['Généraliste', 'Cardiologie', 'Pédiatrie'],
            'services' => ['Consultation', 'Urgences', 'Hospitalisation', 'Imagerie'],
            'rating' => 5,
            'reviews' => 42,
            'opening_hours' => 'Lundi - Vendredi: 8h00 - 18h00',
            'description' => 'La Clinique de Moroni est un établissement de santé moderne situé au cœur de la capitale. Nous proposons des soins de qualité dans un cadre agréable et sécurisé.',
            'doctors' => [
                ['name' => 'Dr. Mohamed Abdallah', 'specialty' => 'Cardiologue'],
                ['name' => 'Dr. Fatima Ali', 'specialty' => 'Pédiatre'],
                ['name' => 'Dr. Ahmed Said', 'specialty' => 'Généraliste'],
            ],
            'image' => 'clinique-moroni.jpg'
        ];

        return $this->render('clinics/detail.html.twig', [
            'clinic' => $clinic,
        ]);
    }
}