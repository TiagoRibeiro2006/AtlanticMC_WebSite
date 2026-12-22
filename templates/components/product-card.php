<?php
$localizedProduct = localized_product($product);
$productUrl = route_url('product', ['id' => (int) $product['id']]);
?>
<article class="package" data-product-analytics data-product-id="<?= (int) $product['id'] ?>" data-product-analytics-endpoint="<?= e(url('ajax/product-interaction.php')) ?>">
    <a class="image" href="<?= e($productUrl) ?>" aria-hidden="true" tabindex="-1">
        <div class="package-image-wrap">
            <img class="package-image-main" src="<?= e(url((string) $product['image'])) ?>" alt="" loading="lazy" decoding="async">
        </div>
    </a>
    <div class="info">
        <h2 class="name"><a href="<?= e($productUrl) ?>"><?= e((string) $localizedProduct['name']) ?></a></h2>
        <div class="price">
            <?php if (product_has_discount($product)): ?>
                <span class="discount"><?= e(format_money((int) $product['price_cents'], (string) $product['currency'])) ?></span>
            <?php endif; ?>
            <span class="package-active-price"><?= e(format_money(product_effective_price_cents($product), (string) $product['currency'])) ?></span>
        </div>
        <form
            class="package-purchase"
            action="<?= e(url('actions/add_to_cart.php')) ?>"
            method="post"
            data-ajax-cart
            data-ajax-url="<?= e(url('ajax/cart.php')) ?>"
            data-cart-operation="add"
        >
            <?= csrf_field() ?>
            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
            <input type="hidden" name="return_to" value="<?= e(current_public_return_path()) ?>">
            <input type="hidden" name="quantity" value="1">
            <button class="button button--primary package-add" type="submit" aria-label="<?= e(t('catalog.add_to_cart')) ?>: <?= e((string) $localizedProduct['name']) ?>" title="<?= e(t('catalog.add_to_cart')) ?>">
                <i class="fa-solid fa-cart-plus" aria-hidden="true"></i>
            </button>
        </form>
    </div>
</article>
