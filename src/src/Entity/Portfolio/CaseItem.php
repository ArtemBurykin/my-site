<?php

namespace App\Entity\Portfolio;

use App\Repository\Portfolio\CaseItemRepository;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * A portfolio case.
 */
#[ORM\Entity(repositoryClass: CaseItemRepository::class)]
class CaseItem
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private DateTimeImmutable $date;

    #[ORM\Column(type: Types::TEXT)]
    private string $description;

    /**
     * @var Collection<int, CaseTag>
     */
    #[ORM\ManyToMany(targetEntity: CaseTag::class)]
    private Collection $tags;

    public function __construct()
    {
        $this->date = new DateTimeImmutable('today');
        $this->tags = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDate(): DateTimeImmutable
    {
        return $this->date;
    }

    public function setDate(DateTimeImmutable $date): self
    {
        $this->date = $date;

        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return Collection<int, CaseTag>
     */
    public function getTags(): Collection
    {
        return $this->tags;
    }

    public function addTag(CaseTag $tag): self
    {
        if (!$this->tags->contains($tag)) {
            $this->tags->add($tag);
        }

        return $this;
    }

    public function removeTag(CaseTag $tag): self
    {
        $this->tags->removeElement($tag);

        return $this;
    }
}
