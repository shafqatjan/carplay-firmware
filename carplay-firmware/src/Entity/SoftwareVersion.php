<?php

namespace App\Entity;

use App\Repository\SoftwareVersionRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: SoftwareVersionRepository::class)]
#[ORM\Table(name: 'software_version')]
class SoftwareVersion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    /**
     * Human-readable product name, e.g. "MMI Prime CIC", "LCI MMI PRO NBT"
     */
    #[ORM\Column(type: 'string', length: 100)]
    #[Assert\NotBlank]
    private string $name = '';

    /**
     * The version string customers enter (without leading "v"), e.g. "3.3.7.mmipri.c"
     */
    #[ORM\Column(type: 'string', length: 100)]
    #[Assert\NotBlank]
    private string $systemVersion = '';

    /**
     * General folder download link (may be empty for latest)
     */
    #[ORM\Column(type: 'string', length: 500, nullable: true)]
    private ?string $link = null;

    /**
     * ST-chip specific download link
     */
    #[ORM\Column(type: 'string', length: 500, nullable: true)]
    private ?string $st = null;

    /**
     * GD-chip specific download link
     */
    #[ORM\Column(type: 'string', length: 500, nullable: true)]
    private ?string $gd = null;

    /**
     * Whether this is the latest version (no update needed)
     */
    #[ORM\Column(type: 'boolean')]
    private bool $latest = false;

    /**
     * Whether this is an LCI hardware entry
     */
    #[ORM\Column(type: 'boolean')]
    private bool $isLci = false;

    /**
     * For LCI entries: CIC, NBT, or EVO
     */
    #[ORM\Column(type: 'string', length: 10, nullable: true)]
    private ?string $lciHwType = null;

    public function getId(): ?int { return $this->id; }

    public function getName(): string { return $this->name; }
    public function setName(string $name): self { $this->name = $name; return $this; }

    public function getSystemVersion(): string { return $this->systemVersion; }
    public function setSystemVersion(string $systemVersion): self { $this->systemVersion = $systemVersion; return $this; }

    public function getLink(): ?string { return $this->link; }
    public function setLink(?string $link): self { $this->link = $link; return $this; }

    public function getSt(): ?string { return $this->st; }
    public function setSt(?string $st): self { $this->st = $st; return $this; }

    public function getGd(): ?string { return $this->gd; }
    public function setGd(?string $gd): self { $this->gd = $gd; return $this; }

    public function isLatest(): bool { return $this->latest; }
    public function setLatest(bool $latest): self { $this->latest = $latest; return $this; }

    public function isLci(): bool { return $this->isLci; }
    public function setIsLci(bool $isLci): self { $this->isLci = $isLci; return $this; }

    public function getLciHwType(): ?string { return $this->lciHwType; }
    public function setLciHwType(?string $lciHwType): self { $this->lciHwType = $lciHwType; return $this; }
}
