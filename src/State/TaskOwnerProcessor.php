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
        private readonly ProcessorInterface $processor,
        private readonly Security           $security,
        private readonly EntityManagerInterface $em
    )
    {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = [])
    {
        // Ensure the data is a Task
        if (!$data instanceof Task) {
            return $this->processor->process($data, $operation, $uriVariables, $context);
        }

        // Retrieve projectId from URI variables
        $projectId = $uriVariables['projectId'] ?? null;

        if ($projectId) {
            $project = $this->em->getRepository(Project::class)->find($projectId);

            if (!$project) {
                throw new \RuntimeException('Project not found');
            }

            // Ensure the current user owns the project
            if ($project->getOwner() !== $this->security->getUser()) {
                throw new \RuntimeException('You cannot create a task in a project you do not own');
            }

            // Assign the project to the task
            $data->setProject($project);
        }

        return $this->processor->process($data, $operation, $uriVariables, $context);
    }
}
