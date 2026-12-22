<main class="main-content" id="main">
    <div class="container search-ajax-shell" data-search-shell data-search-path="<?= e(route_url('search')) ?>">
        <h1 class="sr-only"><?= e(t('home.menu_catalog')) ?></h1>
        <form class="search-form" action="<?= e(route_url('search')) ?>" method="get" role="search" data-ajax-search>
            <label class="sr-only" for="product-search"><?= e(t('search.input_label')) ?></label>
            <div class="search-input-wrap">
                <input
                    id="product-search"
                    name="q"
                    type="search"
                    maxlength="80"
                    value="<?= e($searchQuery) ?>"
                    placeholder="<?= e(t('search.placeholder')) ?>"
                    autocomplete="off"
                >
            </div>
            <?php if ($searchCategory !== ''): ?><input type="hidden" name="category" value="<?= e($searchCategory) ?>"><?php endif; ?>
            <?php if ($searchDiscountOnly): ?><input type="hidden" name="discount" value="1"><?php endif; ?>
            <?php if ($searchSort !== 'relevance'): ?><input type="hidden" name="sort" value="<?= e($searchSort) ?>"><?php endif; ?>
            <button class="search-submit" type="submit" aria-label="<?= e(t('search.submit')) ?>">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            </button>
        </form>
        <div class="catalog-layout">
            <aside class="search-filters" aria-labelledby="catalog-filters-title">
                <div class="search-filter-header">
                    <h2 id="catalog-filters-title"><?= e(t('search.filters')) ?></h2>
                    <?php if ($searchQuery !== '' || $searchCategory !== '' || $searchDiscountOnly || $searchSort !== 'relevance'): ?>
                        <a data-search-link class="search-clear" href="<?= e(route_url('search')) ?>"><?= e(t('search.clear_filters')) ?></a>
                    <?php endif; ?>
                </div>
                <div class="search-filter-group" role="group" aria-labelledby="filter-category-label">
                    <span id="filter-category-label" class="search-filter-label"><?= e(t('search.filter_category')) ?></span>
                    <div class="search-filter-chips">
                        <a data-search-link class="search-filter-chip<?= $searchCategory === '' ? ' is-active' : '' ?>"<?= $searchCategory === '' ? ' aria-current="true"' : '' ?> href="<?= e(route_url('search', product_search_query_parameters($searchQuery, '', $searchDiscountOnly, $searchSort))) ?>"><?= e(t('search.all_categories')) ?></a>
                        <?php foreach ($searchCategories as $filterCategory): ?>
                            <?php $filterSlug = (string) $filterCategory['slug']; ?>
                            <a data-search-link class="search-filter-chip<?= $searchCategory === $filterSlug ? ' is-active' : '' ?>"<?= $searchCategory === $filterSlug ? ' aria-current="true"' : '' ?> href="<?= e(route_url('search', product_search_query_parameters($searchQuery, $filterSlug, $searchDiscountOnly, $searchSort))) ?>"><?= e((string) $filterCategory['name']) ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="search-filter-group" role="group" aria-labelledby="filter-sort-label">
                    <span id="filter-sort-label" class="search-filter-label"><?= e(t('search.sort_by')) ?></span>
                    <div class="search-filter-chips">
                        <?php foreach ([
                            'relevance' => t('search.sort_relevance'),
                            'price-asc' => t('search.sort_price_asc'),
                            'price-desc' => t('search.sort_price_desc'),
                            'name' => t('search.sort_name'),
                        ] as $sortKey => $sortLabel): ?>
                            <a data-search-link class="search-filter-chip<?= $searchSort === $sortKey ? ' is-active' : '' ?>"<?= $searchSort === $sortKey ? ' aria-current="true"' : '' ?> href="<?= e(route_url('search', product_search_query_parameters($searchQuery, $searchCategory, $searchDiscountOnly, $sortKey))) ?>"><?= e($sortLabel) ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <a data-search-link class="search-filter-chip search-filter-discount<?= $searchDiscountOnly ? ' is-active' : '' ?>"<?= $searchDiscountOnly ? ' aria-current="true"' : '' ?> href="<?= e(route_url('search', product_search_query_parameters($searchQuery, $searchCategory, !$searchDiscountOnly, $searchSort))) ?>">
                    <span class="search-filter-check" aria-hidden="true"></span>
                    <?= e(t('search.only_discounts')) ?>
                </a>
            </aside>

            <div class="catalog-results">
                <?php if ($products === []): ?>
                    <section class="search-empty prose">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        <h2><?= e(t('search.no_results')) ?></h2>
                        <a data-search-link class="button button--ghost" href="<?= e(route_url('search')) ?>"><?= e(t('search.show_all')) ?></a>
                    </section>
                <?php else: ?>
                    <section class="catalog-grid search-results-grid" aria-label="<?= e(t('search.results_aria')) ?>">
                        <?php foreach ($products as $product): ?>
                            <?php require TEMPLATE_PATH . '/components/product-card.php'; ?>
                        <?php endforeach; ?>
                    </section>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
