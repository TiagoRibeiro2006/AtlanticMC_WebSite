<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/bootstrap.php';

$pageTitle = t('home.page_title');
$pageDescription = t('home.description');
$bodyClass = 'page-home';
$pageStyles = ['css/pages/home.css'];
$homeCategoryLayout = home_store_category_layout();
$defaultCategoryTextures = [
    'assets/diamante.png' => 'assets/ocean/diamond.png',
    'assets/rubis-saco-pequeno.png.png' => 'assets/ocean/prismarine_crystals.png',
    'assets/atlantic-key.png' => 'assets/ocean/trial_key.png',
    'assets/heart (2).png' => 'assets/ocean/heart.png',
];

foreach (['top', 'bottom'] as $placement) {
    if ($homeCategoryLayout[$placement] !== null) {
        $image = $homeCategoryLayout[$placement]['image'];
        if (isset($defaultCategoryTextures[$image])) {
            $homeCategoryLayout[$placement]['image'] = $defaultCategoryTextures[$image];
        }
    }
}

foreach ($homeCategoryLayout['grid'] as $index => $category) {
    if (isset($defaultCategoryTextures[$category['image']])) {
        $homeCategoryLayout['grid'][$index]['image'] = $defaultCategoryTextures[$category['image']];
    }
}

$homeTopCategory = $homeCategoryLayout['top'];
$homeCategories = $homeCategoryLayout['grid'];
$homeBottomCategory = $homeCategoryLayout['bottom'];
$homeHasCategories = $homeTopCategory !== null || $homeCategories !== [] || $homeBottomCategory !== null;
$homeRecommendedProducts = recommended_products_for_home();
track_product_impressions($homeRecommendedProducts);
