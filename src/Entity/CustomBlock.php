<?php
declare(strict_types=1);

namespace App\Entity;

use App\Repository\CustomBlockRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Custom Block
 * Требуется для управления отдельными текстовыми \ html блоками на странице
 */
#[ORM\Entity(repositoryClass: CustomBlockRepository::class)]
class CustomBlock
{
    /**
     * Custom Block ID
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer', options: ['comment' => 'Custom Block ID'])]
    private int $id;

    /**
     * Описание блока
     */
    #[ORM\Column(type: 'string', length: 255, nullable: true, options: ['comment' => 'Описание блока'])]
    private ?string $customBlockDescription = null;

    /**
     * Url страницы
     */
    #[ORM\Column(type: 'string', length: 255, options: ['comment' => 'Url страницы'])]
    private string $url;

    /**
     * Заголовок
     */
    #[ORM\Column(type: 'string', length: 255, nullable: true, options: ['comment' => 'Заголовок'])]
    private ?string $title = null;

    /**
     * Вес (приоритет)
     */
    #[ORM\Column(type: 'integer', options: ['comment' => 'Вес'])]
    private int $weight;

    /**
     * Содержимое блока
     */
    #[ORM\Column(type: 'text', nullable: true, options: ['comment' => 'Содержимое блока'])]
    private ?string $body = null;

    /**
     * Вернуть ID
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Вернуть описание блока
     */
    public function getCustomBlockDescription(): ?string
    {
        return $this->customBlockDescription;
    }

    /**
     * Установить описание блока
     *
     * @return $this
     */
    public function setCustomBlockDescription(?string $customBlockDescription): self
    {
        $this->customBlockDescription = $customBlockDescription;

        return $this;
    }


    /**
     * Вернуть url страницы
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }

    /**
     * Установить url страницы
     *
     * @return $this
     */
    public function setUrl(string $url): self
    {
        $this->url = $url;

        return $this;
    }

    /**
     * Вернуть заголовок страницы
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }

    /**
     * Установить заголовок страницы
     *
     * @return $this
     */
    public function setTitle(?string $title): self
    {
        $this->title = $title;

        return $this;
    }

    /**
     * Вернуть вес страницы
     */
    public function getWeight(): ?int
    {
        return $this->weight;
    }

    /**
     * Установить вес страницы
     *
     * @return $this
     */
    public function setWeight(int $weight): self
    {
        $this->weight = $weight;

        return $this;
    }

    /**
     * Вернуть body страницы
     */
    public function getBody(): ?string
    {
        return $this->body;
    }

    /**
     * Установить body страницы
     *
     * @return $this
     */
    public function setBody(?string $body): self
    {
        $this->body = $body;

        return $this;
    }
}
