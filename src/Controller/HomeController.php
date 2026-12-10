<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(): Response
    {
        return $this->render('index.html.twig');
    }

    #[Route('/portfolio', name: 'app_portfolio')]
    public function portfolio(): Response
    {
        return $this->render('portfolio.html.twig');
    }

    #[Route('/ensavoirplus', name: 'app_ensavoirplus')]
    public function apropos(): Response
    {
        return $this->render('ensavoirplus.html.twig');
    }

    #[Route('/cv', name: 'app_cv')]
    public function cv(Request $request): Response
    {
        $session = $request->getSession();
        $erreur = null;

        if ($request->isMethod('POST')) {
            $nom = trim((string) $request->request->get('nom'));
            $email = trim((string) $request->request->get('email'));

            if ($nom !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $session->set('cv_nom', $nom);
                return $this->redirectToRoute('app_cv');
            }

            $erreur = 'Merci d’indiquer votre nom et un email valide.';
        }

        return $this->render('cv.html.twig', [
            'erreur' => $erreur,
            'nom' => $session->get('cv_nom'),
        ]);
    }

    #[Route('/cv/word', name: 'app_cv_word')]
    public function word(Request $request): Response
    {
        if (!$request->getSession()->has('cv_nom')) {
            return $this->redirectToRoute('app_cv');
        }

        $html = $this->renderView('cv.html.twig', ['mode' => 'word']);

        return new Response("\xEF\xBB\xBF" . $html, 200, [
            'Content-Type' => 'application/msword; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename=CV.doc',
        ]);
    }
}