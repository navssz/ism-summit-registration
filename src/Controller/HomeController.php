<?php

namespace App\Controller;

use App\Repository\RegistrationRepository;
use App\Repository\SummitRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        SummitRepository $summitRepository,
        RegistrationRepository $registrationRepository
    ): Response {
        $summit = $summitRepository->findOneBy([
            'isactive' => true,
        ]);

        if (!$summit) {
            throw $this->createNotFoundException('No active summit found.');
        }

        $registeredCount = $registrationRepository->count([
            'summit' => $summit,
        ]);

        $availableSeats = $summit->getCapacity() - $registeredCount;

        return $this->render('home/index.html.twig', [
            'summit' => $summit,
            'availableSeats' => $availableSeats,
        ]);
    }
}
