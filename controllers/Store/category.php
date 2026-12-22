<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/bootstrap.php';

$category = strtolower(query_string('slug'));

if ($category === '') {
    $category = public_category_slug_from_request_uri((string) ($_SERVER['REQUEST_URI'] ?? '/')) ?? '';
}

if (public_category_slug_from_path($category) !== $category || store_category_by_slug($category, false) === null) {
    render_not_found_page();
}

redirect_route('search', product_search_query_parameters(
    query_string('q'),
    $category,
    query_string('discount') === '1',
    query_string('sort', 'relevance')
), 301);
