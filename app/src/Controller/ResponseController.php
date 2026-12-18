<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/demo')]
class ResponseController extends AbstractController
{
    // https://localhost/demo/json
    #[Route(path: '/json', name: 'app_demo_json')]
    public function jsonDemo(): JsonResponse
    {
        return $this->json([
            'id' => 1,
            'name' => 'Product 1',
            'price' => 100,
        ]);
    }

    // https://localhost/demo/file
    #[Route(path: '/file', name: 'app_demo_file')]
    public function download(): BinaryFileResponse
    {
        return $this->file($this->getParameter('kernel.project_dir').'/public/files/document.pdf');
    }

    // https://localhost/demo/google
    #[Route(path: '/google', name: 'app_demo_redirect')]
    public function redirectToGoogle(): RedirectResponse
    {
        return $this->redirect('https://www.google.com');
    }

    // https://localhost/demo/home
    #[Route(path: '/home', name: 'app_demo_redirect_route')]
    public function redirectToHome(): RedirectResponse
    {
        return $this->redirectToRoute('app_homepage');
    }
}