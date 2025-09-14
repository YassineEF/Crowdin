<?php

namespace App\Entity;

use App\Repository\UserLanguagesRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\EntityManagerInterface;


#[ORM\Entity(repositoryClass: UserLanguagesRepository::class)]
class UserLanguages
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Languages $language = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }
    public function saveEntity(EntityManagerInterface $entityManager)
    {
        $entityManager->persist($this);
        $entityManager->flush();
    }

    public function removeLanguage(EntityManagerInterface $entityManager)
    {
        $entityManager->remove($this);
        $entityManager->flush();
    }
}
