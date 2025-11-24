<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Link;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Repository\TaskRepository;
use App\State\TaskOwnerProcessor;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: TaskRepository::class)]
#[ApiResource(
    operations: [
        // List tasks of a project
        new GetCollection(
            uriTemplate: '/projects/{projectId}/tasks',
            uriVariables: [
                'projectId' => new Link(
                    fromProperty: 'tasks',
                    fromClass: Project::class
                )
            ],
            shortName: 'Project Tasks',
            security: "is_granted('ROLE_USER') and projectId.getOwner() == user"
        ),

        // Create a task for a project
        new Post(
            uriTemplate: '/projects/{projectId}/tasks',
            uriVariables: [
                'projectId' => new Link(
                    fromProperty: 'tasks',
                    fromClass: Project::class
                )
            ],
            shortName: 'Project Tasks',
            security: "is_granted('ROLE_USER') and projectId.getOwner() == user",
            processor: TaskOwnerProcessor::class
        ),

        // Get a single task
        new Get(
            uriTemplate: '/projects/{projectId}/tasks/{id}',
            uriVariables: [
                'projectId' => new Link(
                    fromProperty: 'tasks',
                    fromClass: Project::class
                ),
                'id' => 'id'
            ],
            shortName: 'Project Tasks',
            security: "is_granted('ROLE_USER') and object.getProject().getOwner() == user"
        ),

        // Update a task
        new Patch(
            uriTemplate: '/projects/{projectId}/tasks/{id}',
            uriVariables: [
                'projectId' => new Link(
                    fromProperty: 'tasks',
                    fromClass: Project::class
                ),
                'id' => 'id'
            ],
            shortName: 'Project Tasks',
            security: "is_granted('ROLE_USER') and object.getProject().getOwner() == user"
        ),

        // Delete a task
        new Delete(
            uriTemplate: '/projects/{projectId}/tasks/{id}',
            uriVariables: [
                'projectId' => new Link(
                    fromProperty: 'tasks',
                    fromClass: Project::class
                ),
                'id' => 'id'
            ],
            shortName: 'Project Tasks',
            security: "is_granted('ROLE_USER') and object.getProject().getOwner() == user"
        ),
    ],
    normalizationContext: ['groups' => ['task:read']],
    denormalizationContext: ['groups' => ['task:write']],
    security: "is_granted('ROLE_USER')"
)]
class Task
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['task:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['task:read', 'task:write'])]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['task:read', 'task:write'])]
    private ?string $description = null;

    #[ORM\Column(length: 255)]
    #[Groups(['task:read', 'task:write'])]
    private ?string $status = 'todo';

    #[ORM\ManyToOne(inversedBy: 'tasks')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['task:read'])]
    private ?Project $project = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getProject(): ?Project
    {
        return $this->project;
    }

    public function setProject(?Project $project): static
    {
        $this->project = $project;

        return $this;
    }
}
