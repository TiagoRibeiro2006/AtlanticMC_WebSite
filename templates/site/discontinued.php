<div class="container discontinued-shell">
    <section class="discontinued-hero">
        <div class="discontinued-status">
            <span class="discontinued-status-dot" aria-hidden="true"></span>
            <?= e(t('discontinued.status')) ?>
        </div>
        <div class="discontinued-icon" aria-hidden="true">
            <i class="fa-solid fa-anchor"></i>
        </div>
        <p class="discontinued-kicker"><?= e(t('discontinued.kicker')) ?></p>
        <h1><?= e(t('discontinued.title')) ?></h1>
        <p class="discontinued-lead"><?= e(t('discontinued.description')) ?></p>
        <div class="discontinued-actions">
            <a class="button button--primary button--large" href="<?= e(route_url('home')) ?>">
                <i class="fa-solid fa-store" aria-hidden="true"></i>
                <?= e(t('discontinued.store_action')) ?>
            </a>
            <a class="button button--ghost button--large" href="<?= e(route_url('cart')) ?>">
                <i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>
                <?= e(t('discontinued.cart_action')) ?>
            </a>
        </div>
    </section>

    <section class="discontinued-safety" aria-label="<?= e(t('discontinued.safety_aria')) ?>">
        <article>
            <span><i class="fa-solid fa-credit-card" aria-hidden="true"></i></span>
            <div>
                <strong><?= e(t('discontinued.no_payment_title')) ?></strong>
                <p><?= e(t('discontinued.no_payment_text')) ?></p>
            </div>
        </article>
        <article>
            <span><i class="fa-solid fa-code" aria-hidden="true"></i></span>
            <div>
                <strong><?= e(t('discontinued.demo_title')) ?></strong>
                <p><?= e(t('discontinued.demo_text')) ?></p>
            </div>
        </article>
        <article>
            <span><i class="fa-solid fa-box-archive" aria-hidden="true"></i></span>
            <div>
                <strong><?= e(t('discontinued.cart_preserved_title')) ?></strong>
                <p><?= e(t('discontinued.cart_preserved_text')) ?></p>
            </div>
        </article>
    </section>

    <?php if ($discontinuedCheckout !== null): ?>
        <section class="discontinued-preview">
            <header>
                <div>
                    <p class="discontinued-kicker"><?= e(t('discontinued.preview_kicker')) ?></p>
                    <h2><?= e(t('discontinued.preview_title')) ?></h2>
                </div>
                <span class="discontinued-validated">
                    <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                    <?= e(t('discontinued.validated')) ?>
                </span>
            </header>

            <div class="discontinued-recipient">
                <span class="discontinued-recipient-icon" aria-hidden="true"><i class="fa-solid fa-user"></i></span>
                <div>
                    <small><?= e(t('discontinued.recipient')) ?></small>
                    <strong><?= e($discontinuedCheckout['recipient']['username']) ?></strong>
                </div>
                <span class="discontinued-platform"><?= e(ucfirst((string) $discontinuedCheckout['recipient']['platform'])) ?></span>
            </div>

            <div class="discontinued-items">
                <?php foreach ($discontinuedCheckout['items'] as $item): ?>
                    <div class="discontinued-item">
                        <span><?= e($item['name']) ?> <small>× <?= (int) $item['quantity'] ?></small></span>
                        <strong><?= e(format_money((int) $item['line_total_cents'])) ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="discontinued-totals">
                <div><span><?= e(t('common.subtotal')) ?></span><strong><?= e(format_money((int) $discontinuedCheckout['subtotal_cents'])) ?></strong></div>
                <?php if ((int) $discontinuedCheckout['discount_cents'] > 0): ?>
                    <div><span><?= e(t('common.discount')) ?></span><strong>-<?= e(format_money((int) $discontinuedCheckout['discount_cents'])) ?></strong></div>
                <?php endif; ?>
                <div class="discontinued-total"><span><?= e(t('common.total')) ?></span><strong><?= e(format_money((int) $discontinuedCheckout['total_cents'])) ?></strong></div>
            </div>

            <p class="discontinued-preview-note">
                <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                <?= e(t('discontinued.preview_note')) ?>
            </p>
        </section>
    <?php endif; ?>
</div>
