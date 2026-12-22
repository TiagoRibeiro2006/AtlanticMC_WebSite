<main class="main-content" id="main">
    <div class="container">
        <a class="button button--ghost product-back" href="<?= e(category_url((string) $product['category'])) ?>">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            <?= e(t('home.menu_catalog')) ?>
        </a>
        <article class="product-detail" aria-labelledby="product-title">
            <div class="product-detail-image">
                <img src="<?= e(url((string) $product['image'])) ?>" alt="" loading="lazy" decoding="async">
            </div>
            <div class="product-detail-info">
                <h1 id="product-title"><?= e((string) $localizedProduct['name']) ?></h1>
                <?php if ($pageDescription !== ''): ?>
                    <p><?= e($pageDescription) ?></p>
                <?php endif; ?>
                <?php if (!empty($metadata['features']) && is_array($metadata['features'])): ?>
                    <ul>
                        <?php foreach ($metadata['features'] as $feature): ?>
                            <li><?= e((string) $feature) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <p class="product-detail-price">
                    <?php if (product_has_discount($product)): ?>
                        <del><?= e(format_money((int) $product['price_cents'], (string) $product['currency'])) ?></del>
                    <?php endif; ?>
                    <strong><?= e(format_money(product_effective_price_cents($product), (string) $product['currency'])) ?></strong>
                </p>
                <form action="<?= e(url('actions/add_to_cart.php')) ?>" method="post" data-ajax-cart data-ajax-url="<?= e(url('ajax/cart.php')) ?>" data-cart-operation="add">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <input type="hidden" name="return_to" value="<?= e(current_public_return_path()) ?>">
                    <label for="product-quantity"><?= e(t('catalog.quantity')) ?></label>
                    <input class="field" id="product-quantity" name="quantity" type="number" min="1" max="<?= (int) config('app.max_cart_quantity') ?>" value="1" required>
                    <button class="button button--primary" type="submit"><?= e(t('catalog.add_to_cart')) ?></button>
                </form>
            </div>
        </article>
    </div>
</main>
