<?php
final class Category
{
    public function __construct(private int $id, private string $name)
    {
        $this->name = trim($name);
        if ($id <= 0 || $this->name === '') {
            throw new InvalidArgumentException('Некорректная категория');
        }
    }
    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
}
