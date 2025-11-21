<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Project;
use App\Entity\Task;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // --- Create a User ---
        $user = new User();
        $user->setEmail('admin@example.com');
        $user->setRoles(['ROLE_ADMIN']);
        $user->setPassword(
            $this->passwordHasher->hashPassword($user, 'password123')
        );
        $manager->persist($user);

        // --- Create a Project ---
        $project = new Project();
        $project->setName('My First Project');
        $project->setDescription('This is a sample project.');
        $project->setOwner($user);
        $manager->persist($project);

        // --- Create Tasks ---
        $task1 = new Task();
        $task1->setTitle('Task One');
        $task1->setDescription('First task description.');
        $task1->setStatus('todo');
        $task1->setProject($project);
        $manager->persist($task1);

        $task2 = new Task();
        $task2->setTitle('Task Two');
        $task2->setDescription('Second task description.');
        $task2->setStatus('in_progress');
        $task2->setProject($project);
        $manager->persist($task2);

        // --- Save to DB ---
        $manager->flush();
    }
}
