<?php

namespace App\Entity;

use App\Repository\ProjectLanguagesToTranslateRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProjectLanguagesToTranslateRepository::class)]
class ProjectLanguagesToTranslate
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'projectLanguagesToTranslates')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Project $projectId = null;

    #[ORM\ManyToOne(inversedBy: 'projectLanguagesToTranslates')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Languages $languagesId = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProjectId(): ?Project
    {
        return $this->projectId;
    }

    public function setProjectId(?Project $projectId): static
    {
        $this->projectId = $projectId;

        return $this;
    }

    public function getLanguagesId(): ?Languages
    {
        return $this->languagesId;
    }

    public function setLanguagesId(?Languages $languagesId): static
    {
        $this->languagesId = $languagesId;

        return $this;
    }
    public function saveEntity($entityManager)
    {
        $entityManager->persist($this);
        $entityManager->flush();
    }

}
