<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/lib')]
class LibController extends AbstractController
{
    #[Route(path: '/{title}', name: 'lib_read', methods: ['GET'])]
    public function read(string $title): Response
    {
        return $this->render('lib/' . $title . '.html.twig');
    }
}
