<?php

declare(strict_types=1);

namespace App\Controller\Api\V1;

use App\Dto\User\UserCreateDto;
use App\Dto\User\UserUpdateDto;
use App\Entity\User;
use App\Repository\UserRepository;
use App\Security\Voter\UserEditVoter;
use App\Service\UserManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\HttpFoundation\Response;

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
            Response::HTTP_CREATED,
            [],
            ['groups' => ['user:read']]
        );
    }

    #[Route('/{id}', name: 'api_v1_users_patch', requirements: ['id' => '\d+'], methods: ['PATCH'])]
    public function patch(
        User $user,
        #[MapRequestPayload()]
        UserUpdateDto $data,
        UserManager $userManager,
    ): JsonResponse
    {
        $this->denyAccessUnlessGranted(UserEditVoter::EDIT, $user);

        $user = $userManager->update($user, $data);

        return $this->json(
            $user,
            Response::HTTP_OK,
            [],
            ['groups' => ['user:read']]
        );
    }

    #[Route('', name: 'api_v1_users_get', methods: ['GET'])]
    public function get(UserRepository $repository): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $users = $repository->findAll();

        return $this->json(
            $users,
            Response::HTTP_OK,
            [],
            ['groups' => ['user:read']]
        );
    }
}
