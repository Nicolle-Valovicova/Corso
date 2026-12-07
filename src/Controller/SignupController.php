<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\SignupType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


final class SignupController extends AbstractController
{
    #[Route('/signup', name: 'app_signup')]
    public function index(EntityManagerInterface $entityManager, Request $request): Response
    {
        $signup = new User();
        $form = $this->createForm(SignupType::class, $signup);
        $form->handlerequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $form->getData();
            $entityManager->persist($signup);
            $entityManager->flush();
        }
        return $this->render('signup/index.html.twig', [
            'form' => $form,
        ]);
    }
}
