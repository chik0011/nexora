<?php

declare(strict_types=1);

namespace App\Tests;

use App\Entity\User;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class UsersControllerTest extends WebTestCase
{
    private ?EntityManagerInterface $entityManager;
    private ?UserPasswordHasherInterface $passwordHasher;
    private JWTTokenManagerInterface $jwtManager;
    private $client;

    /** @var User[] */
    private array $usersToDelete = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->client = static::createClient();

        $container = static::getContainer();

        $this->entityManager = $container->get(EntityManagerInterface::class);
        $this->passwordHasher = $container->get(UserPasswordHasherInterface::class);
        $this->jwtManager = $container->get(JWTTokenManagerInterface::class);
    }

    private function createUser(
        string $firstName = 'John',
        string $lastName = 'Doe'
    ): User {
        $user = new User();

        $user->setEmail(
            'test-'.bin2hex(random_bytes(5)).'@example.test'
        );
        $user->setFirstName($firstName);
        $user->setLastName($lastName);
        $user->setPhone('0645213265');
        $user->setPassword(
            $this->passwordHasher->hashPassword(
                $user,
                'V7!qR2#mL9@xP4zK'
            )
        );
        $user->setRoles(['ROLE_USER']);

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        // Keep track of users created during the test.
        $this->usersToDelete[] = $user;

        return $user;
    }

    public function testMeRequiresAuthentication(): void
    {
        // Act
        $this->client->request('GET', '/api/v1/users/me');

        // Assert
        self::assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
    }

    public function testAuthenticatedUserCanAccessMe(): void
    {
        // Arrange
        $user = $this->createUser();

        // Generate JWT
        $jwt = $this->jwtManager->create($user);

        // Act
        $this->client->request(
            'GET',
            '/api/v1/users/me',
            server: [
                'HTTP_AUTHORIZATION' => 'Bearer '.$jwt,
            ]
        );

        // Assert
        self::assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    public function testUserCannotUpdateAnotherUserProfile(): void
    {
        // Arrange
        $currentUser = $this->createUser('John', 'Doe');
        $targetUser = $this->createUser('Paul', 'Martin');

        // Generate JWT for the authenticated user
        $jwt = $this->jwtManager->create($currentUser);

        // Act: try to update another user's profile
        $this->client->jsonRequest(
            'PATCH',
            '/api/v1/users/'.$targetUser->getId(),
            [
                'firstName' => 'Modified',
            ],
            [
                'HTTP_AUTHORIZATION' => 'Bearer '.$jwt,
            ]
        );

        // Assert
        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    public function testUserCanUpdateOwnProfile(): void
    {
        // Arrange
        $user = $this->createUser();

        // Generate JWT
        $jwt = $this->jwtManager->create($user);

        // Act: update the user's own profile
        $this->client->jsonRequest(
            'PATCH',
            '/api/v1/users/'.$user->getId(),
            [
                'firstName' => 'Jane',
            ],
            [
                'HTTP_AUTHORIZATION' => 'Bearer '.$jwt,
            ]
        );

        // Assert
        self::assertResponseStatusCodeSame(Response::HTTP_OK);

        $response = json_decode(
            $this->client->getResponse()->getContent(),
            true,
            JSON_THROW_ON_ERROR
        );

        self::assertSame('Jane', $response['firstName']);
    }

    protected function tearDown(): void
    {
        foreach ($this->usersToDelete as $user) {
            $this->entityManager->remove($user);
        }

        $this->entityManager->flush();

        parent::tearDown();
    }
}
