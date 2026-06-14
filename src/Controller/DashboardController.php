<?php

namespace App\Controller;

use App\Service\Dashboard\DashboardDataProvider;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DashboardController extends AbstractController
{
    #[Route('/', name: 'dashboard_index', methods: ['GET'])]
    public function index(Request $request, DashboardDataProvider $dashboardDataProvider): Response
    {
        $processId = $request->query->getInt('process') ?: null;

        return $this->render('dashboard/index.html.twig', [
            'dashboard' => $dashboardDataProvider->dashboard($processId),
        ]);
    }
}
