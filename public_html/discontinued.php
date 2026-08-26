<?php require_once dirname(__DIR__) . '/controllers/Site/discontinued.php'; ?>
<!DOCTYPE html>
<html lang="<?= e(current_language()) ?>">
<?php require dirname(__DIR__) . '/templates/layout/head.php'; ?>
<body class="<?= e($bodyClass) ?>">
<div id="wrap">
    <?php require dirname(__DIR__) . '/templates/layout/header.php'; ?>
    <main class="main-content discontinued-main" id="main">
        <?php require dirname(__DIR__) . '/templates/site/discontinued.php'; ?>
    </main>
    <?php require dirname(__DIR__) . '/templates/layout/footer.php'; ?>
</div>
</body>
</html>
