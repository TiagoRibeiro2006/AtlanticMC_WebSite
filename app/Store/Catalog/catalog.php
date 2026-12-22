<?php

declare(strict_types=1);

function product_metadata(array $product): array
{
    $metadata = json_decode((string) ($product['metadata'] ?? '{}'), true);

    return is_array($metadata) ? $metadata : [];
}

function product_discount_price_cents(array $product): ?int
{
    if (!array_key_exists('discount_price_cents', $product) || $product['discount_price_cents'] === null) {
        return null;
    }

    $basePrice = max(0, (int) ($product['price_cents'] ?? 0));
    $discountPrice = (int) $product['discount_price_cents'];

    if ($discountPrice < 0 || $discountPrice >= $basePrice) {
        return null;
    }

    return $discountPrice;
}

function product_has_discount(array $product): bool
{
    return product_discount_price_cents($product) !== null;
}

function product_effective_price_cents(array $product): int
{
    return product_discount_price_cents($product) ?? max(0, (int) ($product['price_cents'] ?? 0));
}

function product_discount_percentage(array $product): ?int
{
    $basePrice = max(0, (int) ($product['price_cents'] ?? 0));
    $discountPrice = product_discount_price_cents($product);

    if ($basePrice < 1 || $discountPrice === null) {
        return null;
    }

    return max(1, min(100, (int) round((($basePrice - $discountPrice) / $basePrice) * 100)));
}

function products_by_category(string $category, bool $includeInactive = false): array
{
    $storeCategory = store_category_by_slug($category, $includeInactive);

    if ($storeCategory === null) {
        return [];
    }

    $sql = 'SELECT p.* FROM products p WHERE p.category_id = :category_id';

    if (!$includeInactive) {
        $sql .= ' AND p.active = 1';
    }

    $sql .= ' ORDER BY p.sort_order ASC, p.id ASC';
    $statement = db()->prepare($sql);
    $statement->execute(['category_id' => (int) $storeCategory['id']]);

    return $statement->fetchAll();
}

function product_by_id(int $productId, bool $includeInactive = false): ?array
{
    $sql = 'SELECT p.*
            FROM products p
            INNER JOIN categories c ON c.id = p.category_id
            WHERE p.id = :id';

    if (!$includeInactive) {
        $sql .= ' AND p.active = 1 AND c.active = 1';
    }

    $statement = db()->prepare($sql);
    $statement->execute(['id' => $productId]);
    $product = $statement->fetch();

    return is_array($product) ? $product : null;
}

function products_by_ids(array $ids): array
{
    $ids = array_values(array_unique(array_filter(array_map('intval', $ids), static fn (int $id): bool => $id > 0)));

    if ($ids === []) {
        return [];
    }

    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $statement = db()->prepare(
        "SELECT p.*
         FROM products p
         INNER JOIN categories c ON c.id = p.category_id
         WHERE p.active = 1
           AND c.active = 1
           AND p.id IN ($placeholders)"
    );
    $statement->execute($ids);
    $products = [];

    foreach ($statement->fetchAll() as $product) {
        $products[(int) $product['id']] = $product;
    }

    return $products;
}
