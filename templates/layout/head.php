<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#102c36">
    <meta name="description" content="<?= e($pageDescription ?? t('head.default_description')) ?>">
    <?php if (isset($pageRobots) && is_string($pageRobots) && trim($pageRobots) !== ''): ?>
        <meta name="robots" content="<?= e($pageRobots) ?>">
    <?php endif; ?>
    <title><?= e($pageTitle ?? config('app.name')) ?></title>
    <?php if (($canonicalUrl = $pageCanonicalUrl ?? current_canonical_url()) !== null): ?>
        <link rel="canonical" href="<?= e($canonicalUrl) ?>">
    <?php endif; ?>
    <link href="<?= e(url('assets/logo1.png')) ?>" rel="icon" type="image/png">
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&amp;family=Silkscreen:wght@400;700&amp;display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="<?= e(url('css/base.css')) ?>" rel="stylesheet">
    <link href="<?= e(url('css/components.css')) ?>" rel="stylesheet">
    <?php foreach (($pageStyles ?? []) as $style): ?>
        <link href="<?= e(url($style)) ?>" rel="stylesheet">
    <?php endforeach; ?>
</head>
