<?php

namespace App\Controller;

use App\Repository\EmployeRepository;
use App\Repository\ServiceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FrontController extends AbstractController{

    #[Route('/', name: 'page_accueil')]
    public function index( ServiceRepository $serviceRepository , EmployeRepository $employeRepository )
    {
        $services = $serviceRepository->findAll();

        $employes = $employeRepository->findAll();

        return $this->render( 'front/index.html.twig' , [
            'services' => $services ,
            'employes' => $employes ,
        ] );
    }
}
