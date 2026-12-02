<?php
require_once __DIR__ . '/../src/Service/CatalogService.php';
function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function money(float $price): string { return number_format($price, 2, ',', ' '); }
$products = $categories = [];
$selected = 0;
$error = '';
$average = 0;
try {
    $catalog = new CatalogService(__DIR__ . '/../data');
    $categories = $catalog->getCategories();
    $raw = $_GET['category'] ?? '0';
    $selected = is_string($raw) ? filter_var($raw, FILTER_VALIDATE_INT) : false;
    if ($selected === false || ($selected !== 0 && !isset($categories[$selected]))) {
        $error = 'Выберите существующую категорию.';
        $selected = 0;
    }
    $products = $selected === 0 ? $catalog->getProducts() : $catalog->filterByCategory($selected);
    $average = $catalog->averagePrice($products);
} catch (Throwable $exception) {
    $error = 'Не удалось загрузить каталог.';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Каталог товаров</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><div class="wrap">Практическая работа №5 <span>PHP ООП</span></div></header>
<main class="wrap">
<section class="panel"><h1>Каталог товаров</h1><p>Классы, конструкторы и модели предметной области</p>
<form method="get"><label for="category">Категория</label><select name="category" id="category"><option value="0">Все категории</option>
<?php foreach ($categories as $category): ?>
<option value="<?= e((string)$category->getId()) ?>" <?= $selected === $category->getId() ? 'selected' : '' ?>><?= e($category->getName()) ?></option>
<?php endforeach; ?></select><button>Показать</button><a href="/">Сбросить</a></form>
<?php if ($error): ?><p role="alert" class="error"><?= e($error) ?></p><?php endif; ?>
</section>
<section class="stats"><div class="panel">Товаров<strong><?= count($products) ?></strong></div><div class="panel">Средняя цена<strong><?= e(money($average)) ?></strong></div><div class="panel">Категорий в каталоге<strong><?= count($categories) ?></strong></div></section>
<h2>Товары</h2>
<?php if (!$products): ?><p class="panel">Товары не найдены.</p><?php endif; ?>
<section class="grid">
<?php foreach ($products as $product): ?>
<article class="panel product"><small>№ <?= e((string)$product->getId()) ?> · <?= e($catalog->categoryName($product)) ?></small><h3><?= e($product->getName()) ?></h3><strong><?= e(money($product->getPrice())) ?></strong><p class="discount">Цена со скидкой 10%: <?= e(money($product->priceWithDiscount(10))) ?></p><span class="status <?= $product->isActive() ? 'active' : '' ?>"><?= e($product->status()) ?></span></article>
<?php endforeach; ?>
</section>
</main></body></html>
