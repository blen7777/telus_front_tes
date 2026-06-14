<?php

namespace App\Controller;

use App\Entity\DashboardUser;
use App\Repository\DashboardUserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;
use Scheb\TwoFactorBundle\Security\TwoFactor\Provider\Google\GoogleAuthenticatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class SignupController extends AbstractController
{
    #[Route('/signup', name: 'app_signup', methods: ['GET', 'POST'])]
    public function signup(
        Request $request,
        EntityManagerInterface $entityManager,
        DashboardUserRepository $users,
        UserPasswordHasherInterface $passwordHasher,
        GoogleAuthenticatorInterface $googleAuthenticator,
    ): Response {
        if (null !== $this->getUser()) {
            return $this->redirectToRoute('dashboard_index');
        }

        $email = strtolower(trim((string) $request->request->get('email', '')));
        $secret = (string) $request->request->get('otp_secret', $googleAuthenticator->generateSecret());
        $errors = [];

        if ($request->isMethod('POST')) {
            $password = (string) $request->request->get('password', '');
            $otpCode = preg_replace('/\s+/', '', (string) $request->request->get('otp_code', ''));

            if (!$this->isCsrfTokenValid('signup', (string) $request->request->get('_csrf_token'))) {
                $errors[] = 'The form token is invalid. Please try again.';
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Enter a valid email address.';
            }

            if (strlen($password) < 8) {
                $errors[] = 'Password must contain at least 8 characters.';
            }

            if (null !== $users->findOneBy(['email' => $email])) {
                $errors[] = 'This email is already registered.';
            }

            $pendingUser = (new DashboardUser())
                ->setEmail('' !== $email ? $email : 'cosmos-dashboard')
                ->setGoogleAuthenticatorSecret($secret)
                ->enableOtp();

            if (null === $otpCode || !$googleAuthenticator->checkCode($pendingUser, $otpCode)) {
                $errors[] = 'Enter a valid Google Authenticator code.';
            }

            if ([] === $errors) {
                $user = (new DashboardUser())
                    ->setEmail($email)
                    ->setRoles(['ROLE_USER'])
                    ->setGoogleAuthenticatorSecret($secret)
                    ->enableOtp();

                $user->setPassword($passwordHasher->hashPassword($user, $password));

                $entityManager->persist($user);
                $entityManager->flush();

                $this->addFlash('success', 'Account created. Log in with your password and OTP code.');

                return $this->redirectToRoute('app_login');
            }
        }

        $qrUser = (new DashboardUser())
            ->setEmail('' !== $email ? $email : 'cosmos-dashboard')
            ->setGoogleAuthenticatorSecret($secret)
            ->enableOtp();
        $qrCode = new QrCode($googleAuthenticator->getQRContent($qrUser), size: 220, margin: 8);
        $qrDataUri = (new SvgWriter())->write($qrCode)->getDataUri();

        return $this->render('security/signup.html.twig', [
            'email' => $email,
            'errors' => $errors,
            'otp_secret' => $secret,
            'qr_data_uri' => $qrDataUri,
        ]);
    }
}
