<?php
require_once __DIR__ . '/../src/Service/CatalogService.php';
function check(bool $result, string $name): void
{
    if (!$result) { throw new RuntimeException('FAIL: ' . $name); }
    echo 'OK: ' . $name . PHP_EOL;
}
$dir = __DIR__ . '/../data';
$catalog = new CatalogService($dir);
$rows = json_decode(file_get_contents($dir . '/products.json'), true, 512, JSON_THROW_ON_ERROR);
$products = $catalog->getProducts();
check(count($products) === count($rows), 'Все товары загружены');
$categories = json_decode(file_get_contents($dir . '/categories.json'), true, 512, JSON_THROW_ON_ERROR);
$names = array_column($categories, 'name', 'id');
foreach ($rows as $i => $row) {
    $p = $products[$i];
    check($p->getId() === $row['id'] && $p->getName() === $row['name'] && $p->getPrice() === (float)$row['price'] && $p->getCategoryId() === $row['category_id'] && $p->isActive() === $row['active'] && $catalog->categoryName($p) === $names[$row['category_id']], 'Товар ' . $row['id']);
}
foreach ($categories as $row) {
    $expected = array_filter($rows, fn($p) => $p['category_id'] === $row['id']);
    check(count($catalog->filterByCategory($row['id'])) === count($expected), 'Фильтр: ' . $row['name']);
}
check(abs($catalog->averagePrice($products) - array_sum(array_column($rows, 'price')) / count($rows)) < 0.00001, 'Средняя цена');
check($catalog->averagePrice([]) === 0.0 && $catalog->filterByCategory(999) === [], 'Пустая выборка');
check((new Product(1, 'Тест', 100, 1))->status() === 'Не указан', 'Необязательное поле');
check((new Product(1, 'Тест', 100, 1, true))->priceWithDiscount(10) === 90.0, 'Скидка');
try {
    new Product(1, 'Тест', -10, 1);
    throw new RuntimeException('Отрицательная цена принята');
} catch (InvalidArgumentException $exception) { echo "OK: Некорректный конструктор\n"; }
$file = fopen($dir . '/class_requirements.csv', 'r');
fgetcsv($file, 0, ';', '"', '');
while (($row = fgetcsv($file, 0, ';', '"', '')) !== false) {
    [$class, $property, $type, $required] = $row;
    $reflection = new ReflectionClass($class);
    check($reflection->hasProperty($property) && (string)$reflection->getProperty($property)->getType() === $type && $reflection->getProperty($property)->isPrivate(), "$class::$property ($type)");
    if ($required === 'yes') {
        $params = $reflection->getConstructor()->getParameters();
        check(count(array_filter($params, fn($p) => $p->getName() === $property && !$p->isOptional())) === 1, "Обязательный параметр $class::$property");
    }
}
fclose($file);
echo "Все проверки пройдены\n";
