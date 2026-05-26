<?php

namespace App\Service;

use App\Entity\Registration;
use App\Entity\Summit;
use App\Repository\RegistrationRepository;
use Doctrine\ORM\EntityManagerInterface;

class RegistrationService
{
    public function __construct(
        private RegistrationRepository $registrationRepository,
        private EntityManagerInterface $entityManager
    ) {
    }

    public function getAvailableSeats(Summit $summit): int
    {
        $registeredCount = $this->registrationRepository->count([
            'summit' => $summit,
        ]);

        return $summit->getCapacity() - $registeredCount;
    }

    public function isSummitFull(Summit $summit): bool
    {
        return $this->getAvailableSeats($summit) <= 0;
    }

    public function isEmailAlreadyRegistered(string $email, Summit $summit): bool
    {
        $existingRegistration = $this->registrationRepository->findOneBy([
            'email' => $email,
            'summit' => $summit,
        ]);

        return $existingRegistration !== null;
    }

    public function completeRegistration(Registration $registration, Summit $summit): Registration
    {
        $registration->setSummit($summit);
        $registration->setStatus('registered');
        $registration->setTicketNumber($this->generateTicketNumber($summit));
        $registration->setCreatedAt(new \DateTimeImmutable());

        $this->entityManager->persist($registration);
        $this->entityManager->flush();

        return $registration;
    }

    private function generateTicketNumber(Summit $summit): string
    {
        return 'ISM-' . strtoupper($summit->getCity()) . '-' . time();
    }
}
