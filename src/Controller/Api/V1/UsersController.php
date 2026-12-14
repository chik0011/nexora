<?php

declare(strict_types=1);

namespace App\Controller\Api\V1;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

#[Route('/api/v1/users')]
final class UsersController extends AbstractController
{
    #[Route('/me', name: 'app_api_v1_me', methods: ['GET'])]
    public function me(#[CurrentUser] User $user): JsonResponse
    {
        $this->denyAccessUnlessGranted('user.is_active', $user);

        return $this->json($user, context: [
            'groups' => ['user:read'],
        ]);
    }
}
