<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $admins = [
            ['admin1@formations.com', 'Dupont', 'Jean'],
            ['admin2@formations.com', 'Martin', 'Bruno'],
        ];

        foreach ($admins as [$email, $lastName, $firstName]) {
            $admin = (new User())
                ->setEmail($email)
                ->setLastName($lastName)
                ->setFirstName($firstName)
                ->setRoles(['ROLE_ADMIN'])
                ->setImageName('default.jpg')
                ->setCreatedAt(new \DateTimeImmutable())
                ->setIsDisabled(false);
            $admin->setPassword($this->hasher->hashPassword($admin, 'password'));
            $manager->persist($admin);
        }

        $manager->flush();
    }
}