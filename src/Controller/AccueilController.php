<?php

namespace App\Controller;

use App\Repository\DoctorRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AccueilController extends AbstractController
{
    public function __construct(private readonly DoctorRepository $doctorRepository)
    {

    }

    #[Route('/', name: 'app_accueil')]
    public function index(): Response
    {
        $medecins = $this->doctorRepository->findAll();

        return $this->render('accueil/index.html.twig', [
            'medecins' => $medecins
        ]);
    }

}