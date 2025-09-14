<?php

namespace App\Entity;

use App\Repository\ProjectRepository;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\Source;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: ProjectRepository::class)]
class Project
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name_project = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Languages $language = null;

    #[ORM\OneToMany(targetEntity: Source::class, mappedBy: 'project')]
    private Collection $sources;

    #[ORM\OneToMany(mappedBy: 'projectId', targetEntity: ProjectLanguagesToTranslate::class)]
    private Collection $projectLanguagesToTranslates;

    public function __construct()
    {
        $this->sources = new ArrayCollection();
        $this->projectLanguagesToTranslates = new ArrayCollection();
    }

    public function getSources()
    {
        return $this->sources;
    }    

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNameProject(): ?string
    {
        return $this->name_project;
    }

    public function setNameProject(string $name_project): static
    {
        $this->name_project = $name_project;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->created_at;
    }

    public function setCreatedAt(\DateTimeImmutable $created_at): static
    {
        $this->created_at = $created_at;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getLanguage(): ?Languages
    {
        return $this->language;
    }

    public function setLanguage(?Languages $language): static
    {
        $this->language = $language;

        return $this;
    }

    public function saveEntity($entityManager)
    {
        $entityManager->persist($this);
        $entityManager->flush();
    }

    public function removeProject($entityManager)
    {
        $entityManager->remove($this);
        $entityManager->flush();
    }

    /**
     * @return Collection<int, ProjectLanguagesToTranslate>
     */
    public function getProjectLanguagesToTranslates(): Collection
    {
        return $this->projectLanguagesToTranslates;
    }

    public function addProjectLanguagesToTranslate(ProjectLanguagesToTranslate $projectLanguagesToTranslate): static
    {
        if (!$this->projectLanguagesToTranslates->contains($projectLanguagesToTranslate)) {
            $this->projectLanguagesToTranslates->add($projectLanguagesToTranslate);
            $projectLanguagesToTranslate->setProjectId($this);
        }

        return $this;
    }

    public function removeProjectLanguagesToTranslate(ProjectLanguagesToTranslate $projectLanguagesToTranslate): static
    {
        if ($this->projectLanguagesToTranslates->removeElement($projectLanguagesToTranslate)) {
            // set the owning side to null (unless already changed)
            if ($projectLanguagesToTranslate->getProjectId() === $this) {
                $projectLanguagesToTranslate->setProjectId(null);
            }
        }

        return $this;
    }
}
