<?php

declare(strict_types=1);

namespace App\Dto\User;

use App\Entity\User;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[UniqueEntity(
    fields: ['email'],
    message: 'This email is already used.',
    entityClass: User::class
)]
final class UserCreateDto
{
    #[Assert\NotBlank]
    #[Assert\Email]
    public ?string $email = null;

    #[Assert\NotBlank]
    #[Assert\Length(max: 100)]
    public ?string $firstName = null;

    #[Assert\NotBlank]
    #[Assert\Length(max: 100)]
    public ?string $lastName = null;

    #[Assert\Regex(
        pattern: '/^(?:\+33|0)[1-9]\d{8}$/',
        message: 'Invalid phone number',
    )]
    #[Assert\Length(max: 20)]
    public ?string $phone = null;

    #[Assert\NotBlank(groups: ['user:create'])]
    #[Assert\PasswordStrength(
        minScore: Assert\PasswordStrength::STRENGTH_MEDIUM,
        groups: ['user:create']
    )]
    #[Assert\Regex('/^(?=.*[0-9])(?=.*[a-z])(?=.*[A-Z])(?=.*\W)(?!.*\s).{8,32}$/', groups: ['user:create'])]
    #[Assert\NotCompromisedPassword(skipOnError: true, groups: ['user:create'])]
    public ?string $plainPassword = null;
}
