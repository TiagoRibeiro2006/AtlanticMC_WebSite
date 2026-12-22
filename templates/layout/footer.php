<footer class="site-footer">
    <div class="container footer-grid">
        <section aria-label="Atlantic SMP">
            <strong class="footer-brand">Atlantic SMP</strong>
            <p><?= e(t('home.description')) ?></p>
            <a href="<?= e(config('app.discord_url')) ?>" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-discord" aria-hidden="true"></i> Discord</a>
        </section>

        <nav aria-labelledby="footer-explore">
            <h2 id="footer-explore"><?= e(t('home.explore_title')) ?></h2>
            <a href="<?= e(route_url('home')) ?>"><?= e(t('common.home')) ?></a>
            <a href="<?= e(route_url('home')) ?>#explorar"><?= e(t('home.explore_title')) ?></a>
            <a href="<?= e(route_url('search')) ?>"><?= e(t('home.menu_catalog')) ?></a>
        </nav>

        <nav aria-labelledby="footer-shop">
            <h2 id="footer-shop"><?= e(t('common.store')) ?></h2>
            <?php foreach (all_store_categories() as $footerCategory): ?>
                <a href="<?= e(category_url((string) $footerCategory['slug'])) ?>"><?= e((string) $footerCategory['name']) ?></a>
            <?php endforeach; ?>
        </nav>

        <nav aria-labelledby="footer-support">
            <h2 id="footer-support"><?= e(t('common.support')) ?></h2>
            <a href="<?= e(route_url('faq')) ?>"><?= e(t('common.faq')) ?></a>
            <a href="<?= e(route_url('rules')) ?>"><?= e(t('footer.rules')) ?></a>
            <a href="<?= e(route_url('purchase-policy')) ?>"><?= e(t('footer.purchase_policy')) ?></a>
            <a href="https://www.livroreclamacoes.pt/Inicio/" target="_blank" rel="noopener noreferrer"><?= e(t('footer.complaints')) ?></a>
        </nav>
    </div>

    <div class="container footer-bottom">
        <div>
            <p>&copy; <?= date('Y') ?> Atlantic SMP</p>
            <p><?= e(t('footer.disclaimer')) ?></p>
        </div>
        <nav aria-label="<?= e(t('footer.legal_aria')) ?>">
            <a href="<?= e(route_url('terms')) ?>"><?= e(t('footer.terms')) ?></a>
            <a href="<?= e(route_url('privacy')) ?>"><?= e(t('footer.privacy')) ?></a>
            <a href="#top"><?= e(t('footer.back_to_top')) ?></a>
        </nav>
    </div>
</footer>
<div
    class="site-notice"
    data-site-notice
    data-message-invalid-response="<?= e(t('js.invalid_response')) ?>"
    data-message-request-failed="<?= e(t('js.request_failed')) ?>"
    data-message-cart-updated="<?= e(t('js.cart_updated')) ?>"
    data-message-cart-failed="<?= e(t('js.cart_failed')) ?>"
    data-message-checkout-url-missing="<?= e(t('js.checkout_url_missing')) ?>"
    data-message-checkout-failed="<?= e(t('js.checkout_failed')) ?>"
    data-message-copy-failed="<?= e(t('js.copy_failed')) ?>"
    data-message-copied="<?= e(t('js.copied')) ?>"
    data-message-language-failed="<?= e(t('js.language_failed')) ?>"
    role="status"
    aria-live="polite"
    hidden
></div>
<script defer src="<?= e(url('js/main.js')) ?>"></script>
<?php foreach (($pageScripts ?? []) as $script): ?>
    <script defer src="<?= e(url($script)) ?>"></script>
<?php endforeach; ?>
