<?php

namespace App\Controller;

use App\Entity\Registration;
use App\Entity\Summit;
use App\Form\RegistrationType;
use App\Repository\SummitRepository;
use App\Service\RegistrationService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(
        Request $request,
        SummitRepository $summitRepository,
        RegistrationService $registrationService
    ): Response {
        $summit = $summitRepository->findOneBy([
            'isactive' => true,
        ]);

        if (!$summit) {
            throw $this->createNotFoundException('No active summit found.');
        }

        if ($registrationService->isSummitFull($summit)) {
            return $this->render('registration/full.html.twig', [
                'summit' => $summit,
            ]);
        }

        $registration = new Registration();

        $form = $this->createForm(RegistrationType::class, $registration);
        $form->handleRequest($request);

        if (!$form->isSubmitted()) {
            return $this->renderRegistrationForm($form, $summit, $registrationService);
        }

        if (!$form->isValid()) {
            $this->addFlash(
                'danger',
                'Please check all required fields before submitting the registration.'
            );

            return $this->renderRegistrationForm($form, $summit, $registrationService);
        }

        $email = $this->normalizeEmail($registration);

        if ($registrationService->isEmailAlreadyRegistered($email, $summit)) {
            $this->addFlash(
                'duplicate_email',
                'This email address is already registered for this summit. Please use another email.'
            );

            return $this->redirectToRoute('app_register');
        }

        $registration->setEmail($email);
        $registrationService->completeRegistration($registration, $summit);

        return $this->redirectToRoute('app_ticket_show', [
            'id' => $registration->getId(),
        ]);
    }

    #[Route('/registration/success/{id}', name: 'app_registration_success')]
    public function success(Registration $registration): Response
    {
        return $this->render('registration/success.html.twig', [
            'registration' => $registration,
        ]);
    }

    private function renderRegistrationForm(
        FormInterface $form,
        Summit $summit,
        RegistrationService $registrationService
    ): Response {
        return $this->render('registration/register.html.twig', [
            'form' => $form,
            'summit' => $summit,
            'availableSeats' => $registrationService->getAvailableSeats($summit),
        ]);
    }

    #[Route('/ticket/{id}', name: 'app_ticket_show')]
    public function ticket(Registration $registration): Response
    {
        return $this->render('ticket/show.html.twig', [
            'registration' => $registration,
        ]);
    }
    private function normalizeEmail(Registration $registration): string
    {
        return strtolower(trim((string) $registration->getEmail()));
    }





}
