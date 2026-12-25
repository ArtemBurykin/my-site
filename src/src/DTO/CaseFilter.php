<?php

namespace App\DTO;

use App\Entity\Portfolio\CaseTag;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

final class CaseFilter
{
    public ?DateTimeImmutable $dateFrom = null;

    public ?DateTimeImmutable $dateTo = null;

    /**
     * A case matches if it has at least one of these tags.
     *
     * @var Collection<int, CaseTag>
     */
    public Collection $tags;

    public function __construct()
    {
        $this->tags = new ArrayCollection();
    }
}
