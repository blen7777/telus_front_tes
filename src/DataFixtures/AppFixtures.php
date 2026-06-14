<?php

namespace App\DataFixtures;

use App\Entity\DashboardUser;
use App\Repository\DashboardUserRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private readonly DashboardUserRepository $users,
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $this->upsertUser($manager, 'demo.user@example.test', 'TestPass123!', 'ROLE_USER', 'RMLJORAZ42L6LNFUL644XEQ54AWHT4EDFWNN4SQSCPXMKTBE2X3Q');
        $this->upsertUser($manager, 'admin.user@example.test', 'AdminPass123!', 'ROLE_ADMIN', 'JBSWY3DPEHPK3PXPJBSWY3DPEHPK3PXPJBSWY3DPEHPK3PXP');

        $manager->flush();
    }

    private function upsertUser(
        ObjectManager $manager,
        string $email,
        string $plainPassword,
        string $role,
        string $otpSecret,
    ): void {
        $user = $this->users->findOneBy(['email' => $email]) ?? new DashboardUser();

        $user->setEmail($email);
        $user->setRoles([$role]);
        $user->setPassword($this->passwordHasher->hashPassword($user, $plainPassword));
        $user->setGoogleAuthenticatorSecret($otpSecret);
        $user->enableOtp();

        $manager->persist($user);
    }
}
