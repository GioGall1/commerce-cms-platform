<?php

namespace App\Entity;

use App\Repository\ProductPropertyValueRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductPropertyValueRepository::class)]
class ProductPropertyValue
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private  string $id;

    #[ORM\Column(type: 'string', length: 255)]
    private string $value;

    #[ORM\ManyToOne(targetEntity: Product::class, inversedBy: 'productPropertyValues')]
    #[ORM\JoinColumn(nullable: false)]
    private Product $Product;

    #[ORM\ManyToOne(targetEntity: ProductProperty::class, inversedBy: 'productPropertyValules')]
    #[ORM\JoinColumn(nullable: false)]
    private ProductProperty $ProductProperty;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(string $value): self
    {
        $this->value = $value;

        return $this;
    }

    public function getProduct(): ?Product
    {
        return $this->Product;
    }

    public function setProduct(?Product $Product): self
    {
        $this->Product = $Product;

        return $this;
    }

    public function getProductProperty(): ?ProductProperty
    {
        return $this->ProductProperty;
    }

    public function setProductProperty(?ProductProperty $ProductProperty): self
    {
        $this->ProductProperty = $ProductProperty;

        return $this;
    }
}
