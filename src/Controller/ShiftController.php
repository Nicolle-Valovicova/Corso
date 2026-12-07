<?php

namespace App\Controller;

use App\Repository\ShiftRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ShiftController extends AbstractController
{
    #[Route('/shift', name: 'app_shift')]
    public function index(ShiftRepository $shiftRepository): Response
    {
        $shifts = $shiftRepository->findAll();
        return $this->render('shift/index.html.twig', [
            'shifts' => $shifts,
        ]);
    }
}
