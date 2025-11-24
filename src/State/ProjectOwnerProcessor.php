<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\Project;
use Symfony\Bundle\SecurityBundle\Security;

class ProjectOwnerProcessor implements ProcessorInterface
{
    public function __construct(
        private readonly ProcessorInterface $decoratedProcessor,
        private readonly Security $security
    ) {}

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = [])
    {
        if ($data instanceof Project && $operation->getMethod() === 'POST') {
            // Assign current user as owner
            $data->setOwner($this->security->getUser());
        }

        return $this->decoratedProcessor->process($data, $operation, $uriVariables, $context);
    }
}
