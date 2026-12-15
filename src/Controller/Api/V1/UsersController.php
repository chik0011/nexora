<?php

declare(strict_types=1);

namespace App\Controller\Api\V1;

use App\Dto\UserCreateDto;
use App\Entity\User;
use App\Service\UserManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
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

    #[Route('', name: 'api_v1_users_create', methods: ['POST'])]
    public function create(
        #[MapRequestPayload(
            validationGroups: ['Default', 'user:create']
        )]
        UserCreateDto $data,
        UserManager $userManager,
    ): JsonResponse
    {
        $user = $userManager->create($data);

        return $this->json(
            $user,
            201,
            [],
            ['groups' => ['user:read']]
        );
    }
}
