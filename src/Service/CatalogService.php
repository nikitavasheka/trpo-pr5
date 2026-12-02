<?php
require_once __DIR__ . '/../Model/Product.php';
require_once __DIR__ . '/../Model/Category.php';

final class CatalogService
{
    private array $products = [];
    private array $categories = [];

    public function __construct(string $directory)
    {
        foreach ($this->readJson($directory . '/categories.json') as $row) {
            $category = new Category($row['id'], $row['name']);
            $this->categories[$category->getId()] = $category;
        }
        foreach ($this->readJson($directory . '/products.json') as $row) {
            $product = new Product($row['id'], $row['name'], $row['price'], $row['category_id'], $row['active'] ?? null);
            if (!isset($this->categories[$product->getCategoryId()])) {
                throw new InvalidArgumentException('Категория товара не найдена');
            }
            $this->products[] = $product;
        }
    }

    private function readJson(string $path): array
    {
        if (!is_readable($path)) {
            throw new RuntimeException('Файл данных недоступен');
        }
        $data = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($data)) {
            throw new RuntimeException('Неверный формат данных');
        }
        return $data;
    }

    public function getCategories(): array { return $this->categories; }
    public function getProducts(): array { return $this->products; }
    public function categoryName(Product $product): string
    {
        return $this->categories[$product->getCategoryId()]->getName();
    }
    public function filterByCategory(int $id): array
    {
        return array_values(array_filter($this->products, fn(Product $p) => $p->belongsTo($id)));
    }
    public function averagePrice(array $products): float
    {
        if (!$products) { return 0; }
        $sum = 0;
        foreach ($products as $product) { $sum += $product->getPrice(); }
        return $sum / count($products);
    }
}
