<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\Task;
use App\Entity\Project;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;

class TaskOwnerProcessor implements ProcessorInterface
{
    public function __construct(
        private readonly ProcessorInterface $decoratedProcessor,
        private readonly Security $security,
        private readonly EntityManagerInterface $em
    ) {}

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = [])
    {
        if ($data instanceof Task && $operation->getMethod() === 'POST') {
            $projectId = $uriVariables['projectId'] ?? null;

            if (!$projectId) {
                throw new \RuntimeException('Project ID is required');
            }

            $project = $this->em->getRepository(Project::class)->find($projectId);

            if (!$project) {
                throw new \RuntimeException('Project not found');
            }

            if ($project->getOwner() !== $this->security->getUser()) {
                throw new \RuntimeException('You cannot create a task in a project you do not own');
            }

            $data->setProject($project);
        }

        return $this->decoratedProcessor->process($data, $operation, $uriVariables, $context);
    }
}
