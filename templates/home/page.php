<?php
$serverDiscontinued = (bool) config('app.store_discontinued');
$playUrl = '#como-entrar';

if ($serverDiscontinued) {
    $playUrl = route_url('discontinued');
}
?>
<section class="ocean-menu" aria-labelledby="home-title">
    <h1 id="home-title">Atlantic</h1>
    <div class="ocean-menu-actions">
        <a class="button button--primary" href="<?= e($playUrl) ?>"><?= e(t('home.menu_play')) ?></a>
        <a class="button button--ghost ocean-menu-catalog" href="<?= e(route_url('search')) ?>"><?= e(t('home.menu_catalog')) ?></a>
        <a class="button button--ghost" href="<?= e(route_url('faq')) ?>"><?= e(t('home.menu_help')) ?></a>
    </div>
</section>

<div class="container home-content">
    <section id="explorar" class="home-section" aria-labelledby="home-categories-title">
        <h2 id="home-categories-title"><?= e(t('home.explore_title')) ?></h2>

        <?php if (!$homeHasCategories): ?>
            <p><?= e(t('home.no_categories_text')) ?></p>
        <?php else: ?>
            <?php if ($homeTopCategory !== null): ?>
                <?php
                $homeBannerCategory = $homeTopCategory;
                $homeBannerPosition = 'top';
                require TEMPLATE_PATH . '/home/category-banner.php';
                ?>
            <?php endif; ?>

            <?php if ($homeCategories !== []): ?>
                <div class="home-grid">
                    <?php foreach ($homeCategories as $category): ?>
                        <a class="home-card" href="<?= e($category['url']) ?>">
                            <img src="<?= e(url($category['image'])) ?>" alt="" width="64" height="64" loading="lazy">
                            <h3><?= e($category['name']) ?></h3>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($homeBottomCategory !== null): ?>
                <?php
                $homeBannerCategory = $homeBottomCategory;
                $homeBannerPosition = 'bottom';
                require TEMPLATE_PATH . '/home/category-banner.php';
                ?>
            <?php endif; ?>
        <?php endif; ?>
    </section>

    <?php if ($homeRecommendedProducts !== []): ?>
        <section class="home-section home-panel" aria-labelledby="home-recommended-title">
            <h2 id="home-recommended-title"><?= e(t('home.suggested_title')) ?></h2>
            <div class="home-grid">
                <?php foreach ($homeRecommendedProducts as $product): ?>
                    <?php $localizedProduct = localized_product($product); ?>
                    <a class="home-card home-product" href="<?= e(route_url('product', ['id' => (int) $product['id']])) ?>">
                        <img src="<?= e(url((string) $product['image'])) ?>" alt="" width="72" height="72" loading="lazy">
                        <h3><?= e((string) $localizedProduct['name']) ?></h3>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!$serverDiscontinued): ?>
        <section class="home-section home-panel" id="como-entrar" aria-labelledby="home-join-title">
            <h2 id="home-join-title"><?= e(t('home.join_title')) ?></h2>
            <div class="home-actions">
                <button class="button button--ghost" type="button" data-copy-value="<?= e((string) config('app.server_ip')) ?>" aria-label="<?= e(t('header.copy_java_aria')) ?>">
                    Java · <?= e((string) config('app.server_ip')) ?>
                </button>
                <?php $bedrockAddress = (string) config('app.bedrock_server_ip') . ':' . (int) config('app.bedrock_server_port'); ?>
                <button class="button button--ghost" type="button" data-copy-value="<?= e($bedrockAddress) ?>" aria-label="<?= e(t('header.copy_bedrock_aria')) ?>">
                    Bedrock · <?= e($bedrockAddress) ?>
                </button>
            </div>
        </section>
    <?php endif; ?>

    <section class="home-section home-panel" aria-labelledby="home-about-title">
        <h2 id="home-about-title"><?= e(t('home.about_title')) ?></h2>
        <p><?= e(t('home.about_community_text')) ?></p>
        <div class="home-actions">
            <a class="button button--ghost" href="<?= e(route_url('faq')) ?>"><?= e(t('common.faq')) ?></a>
            <a class="button button--ghost" href="<?= e(route_url('rules')) ?>"><?= e(t('footer.rules')) ?></a>
        </div>
    </section>
</div>
