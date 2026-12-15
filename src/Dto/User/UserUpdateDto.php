<?php

declare(strict_types=1);

namespace App\Dto\User;

use Symfony\Component\Validator\Constraints as Assert;
class UserUpdateDto {
    #[Assert\NotBlank(allowNull: true)]
    #[Assert\Length(max: 100)]
    public ?string $firstName = null;

    #[Assert\NotBlank(allowNull: true)]
    #[Assert\Length(max: 100)]
    public ?string $lastName = null;

    #[Assert\Regex(
        pattern: '/^(?:\+33|0)[1-9]\d{8}$/',
        message: 'Invalid phone number',
    )]
    #[Assert\Length(max: 20)]
    public ?string $phone = null;
}
