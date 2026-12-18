<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
{
    #[Route(path: '/products', name: 'app_product_index')]
    public function list(Request $request): Response
    {
        $page = $request->query->getInt('page', 1);
        $limit = $request->query->getInt('limit', 10);
        $term = $request->query->getString('term', '');

        if ($request->isMethod('POST')) {
            dd(
                $request->request->all(),
                $request->request->getString('term', ''),
                $request->getPayload()->getString('term', '')
            );
        }

        dd($page, $limit, $term);

        return $this->render('product/list.html.twig');
    }
}