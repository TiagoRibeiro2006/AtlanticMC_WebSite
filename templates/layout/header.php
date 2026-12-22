<?php
$headerRecipient = current_minecraft_recipient();
$headerCartCount = cart_count();
$headerLanguage = current_language();
$nextLanguage = alternate_language();
$languageReturnTo = current_public_return_path();
$headerRoute = current_route_name();
?>
<header class="site-header" id="top">
    <div class="container site-nav">
        <a class="button button--ghost site-recipient" href="<?= e(route_url('login')) ?>" aria-label="<?= e(t('header.choose_recipient_aria')) ?>">
            <i class="fa-solid fa-user" aria-hidden="true"></i>
            <?php if ($headerRecipient === null): ?>
                <span><?= e(t('header.guest')) ?></span>
            <?php else: ?>
                <span><?= e($headerRecipient['username']) ?></span>
            <?php endif; ?>
        </a>
        <details class="site-menu">
            <summary class="button button--ghost site-brand">
                <img src="<?= e(url('assets/ocean/heart_of_the_sea.png')) ?>" width="24" height="24" alt="" loading="lazy">
                <span>Atlantic SMP</span>
            </summary>
            <nav class="site-nav-categories" aria-label="Atlantic SMP">
                <a class="button button--ghost" href="<?= e(route_url('home')) ?>"<?= $headerRoute === 'home' ? ' aria-current="page"' : '' ?>>
                    <?= e(t('common.home')) ?>
                </a>
                <?php if ($headerRoute !== 'search'): ?>
                    <a class="button button--ghost" href="<?= e(route_url('search')) ?>"><?= e(t('home.menu_catalog')) ?></a>
                <?php endif; ?>
                <?php foreach (all_store_categories() as $headerCategory): ?>
                    <a class="button button--ghost" href="<?= e(category_url((string) $headerCategory['slug'])) ?>">
                        <?= e((string) $headerCategory['name']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </details>
        <nav class="site-nav-actions" aria-label="<?= e(t('header.store_actions')) ?>">
            <form action="<?= e(url('actions/language.php')) ?>" method="post" data-ajax-language data-ajax-url="<?= e(url('ajax/language.php')) ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="language" value="<?= e($nextLanguage) ?>">
                <input type="hidden" name="return_to" value="<?= e($languageReturnTo) ?>">
                <button class="button button--ghost language-button" type="submit" aria-label="<?= e(t('language.switch_to_' . $nextLanguage)) ?>">
                    <img class="language-flag" src="<?= e(url('assets/flag-' . $headerLanguage . '.png')) ?>" width="22" height="15" alt="" loading="lazy">
                    <?= e(language_label($headerLanguage)) ?>
                </button>
            </form>
            <a class="button button--ghost cart-button" href="<?= e(route_url('cart')) ?>" aria-label="<?= e(t('header.open_cart')) ?>">
                <i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>
                <span class="cart-count" data-cart-count<?= $headerCartCount === 0 ? ' hidden' : '' ?>><?= $headerCartCount ?></span>
            </a>
        </nav>
    </div>
</header>
<?php require TEMPLATE_PATH . '/components/flash.php'; ?>
