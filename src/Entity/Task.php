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
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TaskRepository::class)]
#[ApiResource(
    operations: [
        // Nested collection for a project
        new GetCollection(
            uriTemplate: '/projects/{projectId}/tasks',
            uriVariables: [
                'projectId' => new Link(fromProperty: 'tasks', fromClass: 'App\Entity\Project')
            ],
            shortName: 'Project Tasks'
        ),
        // Create a Task for a specific project
        new Post(
            uriTemplate: '/projects/{projectId}/tasks',
            uriVariables: [
                'projectId' => new Link(fromProperty: 'tasks', fromClass: 'App\Entity\Project')
            ],
            shortName: 'Project Tasks'
        ),
        // Single Task operations (nested through project)
        new Get(
            uriTemplate: '/projects/{projectId}/tasks/{id}',
            uriVariables: [
                'projectId' => new Link(fromProperty: 'tasks', fromClass: 'App\Entity\Project'),
                'id' => 'id'
            ],
            shortName: 'Project Tasks'
        ),
        new Patch(
            uriTemplate: '/projects/{projectId}/tasks/{id}',
            uriVariables: [
                'projectId' => new Link(fromProperty: 'tasks', fromClass: 'App\Entity\Project'),
                'id' => 'id'
            ],
            shortName: 'Project Tasks'
        ),
        new Delete(
            uriTemplate: '/projects/{projectId}/tasks/{id}',
            uriVariables: [
                'projectId' => new Link(fromProperty: 'tasks', fromClass: 'App\Entity\Project'),
                'id' => 'id'
            ],
            shortName: 'Project Tasks'
        ),
    ]
)]
class Task
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 255)]
    private ?string $status = 'todo';

    #[ORM\ManyToOne(inversedBy: 'tasks')]
    #[ORM\JoinColumn(nullable: false)]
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
