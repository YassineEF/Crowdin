<?php

namespace App\Entity;

use App\Repository\LanguagesRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LanguagesRepository::class)]
class Languages
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $Language = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $IsoCode = null;

    #[ORM\OneToMany(mappedBy: 'languagesId', targetEntity: ProjectLanguagesToTranslate::class)]
    private Collection $projectLanguagesToTranslates;

    public function __construct()
    {
        $this->projectLanguagesToTranslates = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function __toString() {
        return $this->Language;
    }
    public function getLanguage(): ?string
    {
        return $this->Language;
    }

    public function setLanguage(?string $Language): static
    {
        $this->Language = $Language;

        return $this;
    }

    public function getIsoCode(): ?string
    {
        return $this->IsoCode;
    }

    public function setIsoCode(?string $IsoCode): static
    {
        $this->IsoCode = $IsoCode;

        return $this;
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
            $projectLanguagesToTranslate->setLanguagesId($this);
        }

        return $this;
    }

    public function removeProjectLanguagesToTranslate(ProjectLanguagesToTranslate $projectLanguagesToTranslate): static
    {
        if ($this->projectLanguagesToTranslates->removeElement($projectLanguagesToTranslate)) {
            // set the owning side to null (unless already changed)
            if ($projectLanguagesToTranslate->getLanguagesId() === $this) {
                $projectLanguagesToTranslate->setLanguagesId(null);
            }
        }

        return $this;
    }
}
