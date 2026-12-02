<?php
final class Product
{
    public function __construct(
        private int $id,
        private string $name,
        private float $price,
        private int $categoryId,
        private ?bool $active = null
    ) {
        $this->name = trim($name);
        if ($id <= 0 || $this->name === '' || !is_finite($price) || $price < 0 || $categoryId <= 0) {
            throw new InvalidArgumentException('Некорректные данные товара');
        }
    }

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getPrice(): float { return $this->price; }
    public function getCategoryId(): int { return $this->categoryId; }
    public function belongsTo(int $id): bool { return $this->categoryId === $id; }
    public function isActive(): bool { return $this->active === true; }
    public function status(): string
    {
        return $this->active === null ? 'Не указан' : ($this->isActive() ? 'Активен' : 'Неактивен');
    }
    public function priceWithDiscount(float $percent): float
    {
        if (!is_finite($percent) || $percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Скидка должна быть от 0 до 100');
        }
        return round($this->price * (1 - $percent / 100), 2);
    }
}
