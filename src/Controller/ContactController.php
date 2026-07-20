<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ContactController extends AbstractController
{
    // ====== PAGE CONTACT ======
    
    #[Route('/contact', name: 'app_contact')]
    public function index(): Response
    {
        return $this->render('contact/index.html.twig');
    }

    // ====== PAGE BLOG ======
    
    #[Route('/blog', name: 'app_blog')]
    public function blog(): Response
    {
        // Données fictives des articles
        $articles = [
            [
                'id' => 1,
                'title' => 'La téléconsultation : l\'avenir de la santé aux Comores',
                'excerpt' => 'Découvrez comment la téléconsultation transforme l\'accès aux soins dans l\'archipel des Comores.',
                'category' => 'Téléconsultation',
                'date' => '15 Juillet 2026',
                'author' => 'Dr. Mohamed',
                'image' => 'teleconsultation.jpg',
                'read_time' => 5
            ],
            [
                'id' => 2,
                'title' => 'Comment digitaliser votre clinique avec afya',
                'excerpt' => 'Un guide pratique pour les établissements de santé qui souhaitent passer au numérique.',
                'category' => 'Digitalisation',
                'date' => '10 Juillet 2026',
                'author' => 'Admin afya',
                'image' => 'digitalisation.jpg',
                'read_time' => 7
            ],
            [
                'id' => 3,
                'title' => 'Les bienfaits du dossier médical numérique',
                'excerpt' => 'Pourquoi le dossier médical numérique est essentiel pour une meilleure continuité des soins.',
                'category' => 'Dossier médical',
                'date' => '5 Juillet 2026',
                'author' => 'Dr. Fatima',
                'image' => 'dossier-medical.jpg',
                'read_time' => 4
            ],
            [
                'id' => 4,
                'title' => 'afya : 3 mois après le lancement',
                'excerpt' => 'Bilan des premiers mois de la plateforme e-santé afya aux Comores.',
                'category' => 'Actualités',
                'date' => '1 Juillet 2026',
                'author' => 'Admin afya',
                'image' => 'bilan.jpg',
                'read_time' => 6
            ],
            [
                'id' => 5,
                'title' => 'Comment prendre rendez-vous en ligne avec afya',
                'excerpt' => 'Un tutoriel simple pour prendre votre premier rendez-vous sur la plateforme.',
                'category' => 'Tutoriel',
                'date' => '25 Juin 2026',
                'author' => 'Support afya',
                'image' => 'tutoriel-rdv.jpg',
                'read_time' => 3
            ],
        ];

        return $this->render('contact/blog.html.twig', [
            'articles' => $articles,
        ]);
    }

    // ====== PAGE FAQ ======
    
    #[Route('/faq', name: 'app_faq')]
    public function faq(): Response
    {
        $faqs = [
            [
                'question' => 'Comment créer un compte sur afya ?',
                'answer' => 'Pour créer un compte, cliquez sur "S\'inscrire" en haut à droite. Choisissez votre type de compte (Patient, Clinique ou Médecin) et remplissez le formulaire. C\'est gratuit et rapide !'
            ],
            [
                'question' => 'Comment prendre un rendez-vous avec un médecin ?',
                'answer' => 'Connectez-vous à votre compte, recherchez un médecin par spécialité ou par clinique, consultez ses créneaux disponibles et choisissez celui qui vous convient. Vous recevrez une confirmation par SMS/email.'
            ],
            [
                'question' => 'Comment fonctionne la téléconsultation ?',
                'answer' => 'La téléconsultation vous permet de consulter un médecin à distance en vidéo. Prenez rendez-vous comme d\'habitude, puis au moment du rendez-vous, cliquez sur le lien de la visioconférence dans votre espace patient.'
            ],
            [
                'question' => 'Est-ce que l\'inscription est vraiment gratuite ?',
                'answer' => 'Oui ! L\'inscription et l\'utilisation de la plateforme sont entièrement gratuites au lancement. Aucun abonnement ni commission n\'est facturé pour le moment.'
            ],
            [
                'question' => 'Comment puis-je accéder à mon dossier médical ?',
                'answer' => 'Connectez-vous à votre compte et rendez-vous dans la section "Mon dossier médical". Vous y trouverez votre historique complet, vos ordonnances et vos résultats d\'analyses.'
            ],
            [
                'question' => 'Comment inscrire ma clinique sur afya ?',
                'answer' => 'Cliquez sur "Inscrire ma clinique" dans le menu "Pour qui ?". Remplissez le formulaire avec les informations de votre établissement. Votre demande sera validée par notre équipe.'
            ],
            [
                'question' => 'Mes données sont-elles sécurisées ?',
                'answer' => 'Absolument ! La sécurité et la confidentialité de vos données médicales sont notre priorité. Toutes les données sont chiffrées et nous respectons les normes les plus strictes.'
            ],
            [
                'question' => 'Comment contacter le support ?',
                'answer' => 'Vous pouvez nous contacter via notre page contact, par email à contact@afya-comores.com ou par téléphone au +269 123 45 67. Nous vous répondrons dans les plus brefs délais.'
            ],
        ];

        return $this->render('contact/faq.html.twig', [
            'faqs' => $faqs,
        ]);
    }

    // ====== PAGE SUPPORT ======
    
    #[Route('/support', name: 'app_support')]
    public function support(): Response
    {
        return $this->render('contact/support.html.twig');
    }

    // ====== ARTICLE DU BLOG (Détail) ======
    
    #[Route('/blog/{id}', name: 'app_blog_article')]
    public function blogArticle($id): Response
    {
        // Données fictives d'un article
        $article = [
            'id' => $id,
            'title' => 'La téléconsultation : l\'avenir de la santé aux Comores',
            'excerpt' => 'Découvrez comment la téléconsultation transforme l\'accès aux soins dans l\'archipel des Comores.',
            'category' => 'Téléconsultation',
            'date' => '15 Juillet 2026',
            'author' => 'Dr. Mohamed',
            'content' => '<p>La téléconsultation révolutionne l\'accès aux soins aux Comores. Dans un archipel où les distances et les contraintes géographiques limitent souvent l\'accès aux soins, cette technologie offre une solution innovante.</p>
                          <p>Avec afya, les patients peuvent consulter des médecins à distance, en vidéo, depuis leur domicile. Cela permet de réduire les déplacements, d\'économiser du temps et d\'améliorer l\'accès aux soins dans les zones reculées.</p>
                          <h3>Comment ça fonctionne ?</h3>
                          <p>Il suffit de prendre rendez-vous comme d\'habitude, puis au moment du rendez-vous, de cliquer sur le lien de la visioconférence. La consultation se déroule en direct, comme si vous étiez dans le cabinet du médecin.</p>
                          <h3>Les avantages de la téléconsultation</h3>
                          <ul>
                            <li>Gain de temps et de déplacement</li>
                            <li>Accès aux soins pour les personnes isolées</li>
                            <li>Suivi régulier des maladies chroniques</li>
                            <li>Réduction du risque de contagion</li>
                          </ul>'
        ];

        return $this->render('contact/blog_article.html.twig', [
            'article' => $article,
        ]);
    }
}