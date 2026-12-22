<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/bootstrap.php';

$productId = filter_var(query_string('id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$product = null;

if ($productId !== false) {
    $product = product_by_id($productId);
}

if ($product === null) {
    render_not_found_page();
}

$localizedProduct = localized_product($product);
$metadata = localized_product_metadata($product);
$pageTitle = config('app.name') . ' - ' . $localizedProduct['name'];
$pageDescription = (string) $localizedProduct['description'];
$pageCanonicalUrl = route_url('product', ['id' => $productId]);
$pageStyles = ['css/pages/product.css'];
