<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PageController
{
    #[Route(path: '/', name: 'app_homepage')]
    public function index(): Response
    {
        return new Response(
            '<html><body><h1>Hello World!</h1></body></html>'
        );
    }
}
