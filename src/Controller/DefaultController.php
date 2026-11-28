<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DefaultController extends AbstractController
{
    #[Route(path: '/', name: 'homepage')]
    public function index(): Response
    {
        return $this->render('index.html.twig');
    }

    #[Route(path: '/page/{title}', name: 'app_page_view')]
    public function view(string $title): Response
    {
        $pages = [
            '25-12-2019',
            '24-04-2019',
            '27-03-2019',
            '08-02-2019',
            '08-05-2020',
            '32-05-2020'
        ];
        if (\in_array($title, $pages, true)) {
            return $this->render($title . '.html.twig');
        }

        return $this->redirectToRoute('homepage');
    }
}
