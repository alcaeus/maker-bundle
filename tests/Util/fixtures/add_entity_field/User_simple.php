<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class User
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column()]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: false, options: ['comment' => 'new field'])]
    public ?string $fooProp = null;

    public function getId(): ?int
    {
        return $this->id;
    }
}
