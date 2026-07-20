<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    // ====== CONNEXION ======
    
    #[Route('/connexion', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('app_index');
        }

        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    // ====== INSCRIPTION ======
    
    #[Route('/inscription', name: 'app_register')]
    public function register(): Response
    {
        return $this->render('security/register.html.twig');
    }

    // ====== MOT DE PASSE OUBLIÉ ======
    
    #[Route('/mot-de-passe-oublie', name: 'app_forgot_password')]
    public function forgotPassword(): Response
    {
        return $this->render('security/forgot_pass.html.twig');
    }

    // ====== TRAITEMENT INSCRIPTION PATIENT ======
    
    #[Route('/inscription/patient/traitement', name: 'app_register_patient_submit', methods: ['POST'])]
    public function registerPatientSubmit(Request $request): Response
    {
        // Récupération des données du formulaire
        $email = $request->request->get('email');
        $phone = $request->request->get('phone');
        $password = $request->request->get('password');
        $confirmPassword = $request->request->get('confirm_password');
        $civility = $request->request->get('civility');
        $lastName = $request->request->get('last_name');
        $firstName = $request->request->get('first_name');
        $birthDate = $request->request->get('birth_date');
        $birthPlace = $request->request->get('birth_place');
        $nationality = $request->request->get('nationality');
        $island = $request->request->get('island');
        $city = $request->request->get('city');
        $address = $request->request->get('address');
        $profession = $request->request->get('profession');
        $familyStatus = $request->request->get('family_status');
        $bloodType = $request->request->get('blood_type');
        $weight = $request->request->get('weight');
        $height = $request->request->get('height');
        $allergies = $request->request->get('allergies');
        $medicalHistory = $request->request->get('medical_history');
        $surgicalHistory = $request->request->get('surgical_history');
        $currentTreatments = $request->request->get('current_treatments');
        $emergencyContact = $request->request->get('emergency_contact');
        $emergencyPhone = $request->request->get('emergency_phone');

        // Validation des champs obligatoires
        if (!$email || !$phone || !$password || !$confirmPassword || !$lastName || !$firstName) {
            $this->addFlash('error', 'Veuillez remplir tous les champs obligatoires.');
            return $this->redirectToRoute('app_register');
        }

        // Vérification que les mots de passe correspondent
        if ($password !== $confirmPassword) {
            $this->addFlash('error', 'Les mots de passe ne correspondent pas.');
            return $this->redirectToRoute('app_register');
        }

        // Vérification de la longueur du mot de passe
        if (strlen($password) < 8) {
            $this->addFlash('error', 'Le mot de passe doit contenir au moins 8 caractères.');
            return $this->redirectToRoute('app_register');
        }

        // Ici, logique d'enregistrement en base de données
        // Création de l'utilisateur Patient
        // $user = new User();
        // $user->setEmail($email);
        // $user->setPhone($phone);
        // $user->setPassword($password);
        // $user->setRoles(['ROLE_PATIENT']);
        // ...

        // Message de succès
        $this->addFlash('success', 'Votre compte patient a été créé avec succès ! Vous pouvez maintenant vous connecter.');

        return $this->redirectToRoute('app_login');
    }

    // ====== TRAITEMENT INSCRIPTION CLINIQUE ======
    
    #[Route('/inscription/clinique/traitement', name: 'app_register_clinic_submit', methods: ['POST'])]
    public function registerClinicSubmit(Request $request): Response
    {
        // Récupération des données du formulaire
        $email = $request->request->get('email');
        $phone = $request->request->get('phone');
        $password = $request->request->get('password');
        $confirmPassword = $request->request->get('confirm_password');
        $clinicName = $request->request->get('clinic_name');
        $island = $request->request->get('island');
        $city = $request->request->get('city');
        $address = $request->request->get('address');
        $clinicType = $request->request->get('clinic_type');
        $specialties = $request->request->get('specialties');
        $doctorCount = $request->request->get('doctor_count');
        $bedCount = $request->request->get('bed_count');
        $roomCount = $request->request->get('room_count');
        $openingHours = $request->request->get('opening_hours');
        $openingDays = $request->request->get('opening_days');

        // Validation des champs obligatoires
        if (!$email || !$phone || !$password || !$confirmPassword || !$clinicName || !$island || !$city) {
            $this->addFlash('error', 'Veuillez remplir tous les champs obligatoires.');
            return $this->redirectToRoute('app_register');
        }

        // Vérification que les mots de passe correspondent
        if ($password !== $confirmPassword) {
            $this->addFlash('error', 'Les mots de passe ne correspondent pas.');
            return $this->redirectToRoute('app_register');
        }

        // Vérification de la longueur du mot de passe
        if (strlen($password) < 8) {
            $this->addFlash('error', 'Le mot de passe doit contenir au moins 8 caractères.');
            return $this->redirectToRoute('app_register');
        }

        // Ici, logique d'enregistrement en base de données
        // Création de l'utilisateur Clinique
        // $user = new User();
        // $user->setEmail($email);
        // $user->setPhone($phone);
        // $user->setPassword($password);
        // $user->setRoles(['ROLE_CLINIC']);
        // ...
        // 
        // Création de la clinique
        // $clinic = new Clinic();
        // $clinic->setName($clinicName);
        // $clinic->setUser($user);
        // ...

        // Message de succès
        $this->addFlash('success', 'Votre clinique a été inscrite avec succès ! Un administrateur va valider votre demande.');

        return $this->redirectToRoute('app_login');
    }

    // ====== TRAITEMENT INSCRIPTION MÉDECIN ======
    
    #[Route('/inscription/medecin/traitement', name: 'app_register_doctor_submit', methods: ['POST'])]
    public function registerDoctorSubmit(Request $request): Response
    {
        // Récupération des données du formulaire
        $email = $request->request->get('email');
        $phone = $request->request->get('phone');
        $password = $request->request->get('password');
        $confirmPassword = $request->request->get('confirm_password');
        $fullName = $request->request->get('full_name');
        $specialty = $request->request->get('specialty');
        $registrationNumber = $request->request->get('registration_number');
        $clinicAffiliation = $request->request->get('clinic_affiliation');
        $experience = $request->request->get('experience');

        // Validation des champs obligatoires
        if (!$email || !$phone || !$password || !$confirmPassword || !$fullName || !$specialty || !$registrationNumber) {
            $this->addFlash('error', 'Veuillez remplir tous les champs obligatoires.');
            return $this->redirectToRoute('app_register');
        }

        // Vérification que les mots de passe correspondent
        if ($password !== $confirmPassword) {
            $this->addFlash('error', 'Les mots de passe ne correspondent pas.');
            return $this->redirectToRoute('app_register');
        }

        // Vérification de la longueur du mot de passe
        if (strlen($password) < 8) {
            $this->addFlash('error', 'Le mot de passe doit contenir au moins 8 caractères.');
            return $this->redirectToRoute('app_register');
        }

        // Ici, logique d'enregistrement en base de données
        // Création de l'utilisateur Médecin
        // $user = new User();
        // $user->setEmail($email);
        // $user->setPhone($phone);
        // $user->setPassword($password);
        // $user->setRoles(['ROLE_DOCTOR']);
        // ...
        // 
        // Création du médecin
        // $doctor = new Doctor();
        // $doctor->setUser($user);
        // $doctor->setFullName($fullName);
        // ...

        // Message de succès
        $this->addFlash('success', 'Votre compte médecin a été créé avec succès ! Vous pouvez maintenant vous connecter.');

        return $this->redirectToRoute('app_login');
    }

    // ====== DÉCONNEXION ======
    
    #[Route('/deconnexion', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('Cette méthode sera interceptée par le firewall de Symfony.');
    }
}