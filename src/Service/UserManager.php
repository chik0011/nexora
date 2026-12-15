<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\User\UserCreateDto;
use App\Dto\User\UserUpdateDto;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserManager
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function create(UserCreateDto $data): User
    {
        $user = new User();

        $user->setEmail($data->email);
        $user->setFirstName($data->firstName);
        $user->setLastName($data->lastName);
        $user->setPhone($data->phone);

        $user->setPassword(
            $this->passwordHasher->hashPassword($user, $data->plainPassword)
        );

        $user->setRoles(['ROLE_USER']);

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        return $user;
    }

    public function update(User $user, UserUpdateDto $data): User
    {
        if ($data->firstName !== null) {
            $user->setFirstName($data->firstName);
        }

        if ($data->lastName !== null) {
            $user->setLastName($data->lastName);
        }

        if ($data->phone !== null) {
            $user->setPhone($data->phone);
        }

        $this->entityManager->flush();

        return $user;
    }
}
