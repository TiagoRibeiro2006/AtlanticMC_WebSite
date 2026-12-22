<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Routing/public_router.php';
require_once dirname(__DIR__) . '/controllers/Site/home.php';
?>
<!DOCTYPE html>
<html lang="<?= e(current_language()) ?>">
<?php require TEMPLATE_PATH . '/layout/head.php'; ?>
<body class="<?= e($bodyClass) ?>">
<div id="wrap">
    <?php require TEMPLATE_PATH . '/layout/header.php'; ?>
    <main id="main">
        <?php require TEMPLATE_PATH . '/home/page.php'; ?>
    </main>
    <?php require TEMPLATE_PATH . '/layout/footer.php'; ?>
</div>
</body>
</html>
