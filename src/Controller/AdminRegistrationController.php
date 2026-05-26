<?php

namespace App\Controller;

use App\Entity\Registration;
use App\Form\RegistrationType;
use App\Repository\RegistrationRepository;
use App\Repository\SummitRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\StreamedResponse;


class AdminRegistrationController extends AbstractController
{
    #[Route('/admin/registrations', name: 'app_admin_registrations')]
    public function index(
        Request $request,
        RegistrationRepository $registrationRepository,
        SummitRepository $summitRepository
    ): Response {
        $summit = $summitRepository->findOneBy([
            'isactive' => true,
        ]);

        if (!$summit) {
            throw $this->createNotFoundException('No active summit found.');
        }

        $sort = $request->query->get('sort', 'createdAt');
        $direction = strtoupper($request->query->get('direction', 'DESC'));

        $allowedSortFields = [
            'id',
            'firstName',
            'lastName',
            'email',
            'organization',
            'mealPreference',
            'createdAt',
        ];

        if (!in_array($sort, $allowedSortFields, true)) {
            $sort = 'createdAt';
        }

        if (!in_array($direction, ['ASC', 'DESC'], true)) {
            $direction = 'DESC';
        }

        $registrations = $registrationRepository->findBy(
            ['summit' => $summit],
            [$sort => $direction]
        );

        return $this->render('admin/registrations.html.twig', [
            'summit' => $summit,
            'registrations' => $registrations,
            'currentSort' => $sort,
            'currentDirection' => $direction,
        ]);
    }
    #[Route('/admin/registrations/edit/{id}', name: 'app_admin_registration_edit')]
    public function edit(
        Registration $registration,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $form = $this->createForm(RegistrationType::class, $registration);

        $form->remove('privacyConsent');
        $form->remove('newsletterConsent');

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $registration->setEmail(strtolower(trim((string) $registration->getEmail())));

            $entityManager->flush();

            $this->addFlash('success', 'Registration updated successfully.');

            return $this->redirectToRoute('app_admin_registrations');
        }

        return $this->render('admin/edit_registration.html.twig', [
            'form' => $form,
            'registration' => $registration,
        ]);
    }

    #[Route('/admin/registrations/delete/{id}', name: 'app_admin_registration_delete')]
    public function delete(
        Registration $registration,
        EntityManagerInterface $entityManager
    ): Response {
        $entityManager->remove($registration);
        $entityManager->flush();

        $this->addFlash('success', 'Registration deleted successfully.');

        return $this->redirectToRoute('app_admin_registrations');
    }

    #[Route('/admin/registrations/export', name: 'app_admin_registrations_export')]
    public function export(
        RegistrationRepository $registrationRepository,
        SummitRepository $summitRepository
    ): StreamedResponse {
        $summit = $summitRepository->findOneBy([
            'isactive' => true,
        ]);

        if (!$summit) {
            throw $this->createNotFoundException('No active summit found.');
        }

        $registrations = $registrationRepository->findBy(
            ['summit' => $summit],
            ['createdAt' => 'DESC']
        );

        $response = new StreamedResponse(function () use ($registrations) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'ID',
                'First Name',
                'Last Name',
                'Email',
                'Phone',
                'Organization',
                'Meal Preference',
                'Ticket Number',
                'Status',
                'Registered At',
            ]);

            foreach ($registrations as $registration) {
                fputcsv($handle, [
                    $registration->getId(),
                    $registration->getFirstName(),
                    $registration->getLastName(),
                    $registration->getEmail(),
                    $registration->getPhone(),
                    $registration->getOrganization(),
                    $registration->getMealPreference(),
                    $registration->getTicketNumber(),
                    $registration->getStatus(),
                    $registration->getCreatedAt()?->format('d.m.Y H:i'),
                ]);
            }

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv; charset=utf-8');
        $response->headers->set('Content-Disposition', 'attachment; filename="ism-summit-registrations.csv"');

        return $response;
    }

}
