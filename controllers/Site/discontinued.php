<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/bootstrap.php';

$pageTitle = t('discontinued.page_title');
$pageDescription = t('discontinued.page_description');
$pageRobots = 'noindex, nofollow';
$bodyClass = 'page-discontinued';
$pageStyles = ['css/pages/discontinued.css'];
$discontinuedCheckout = current_discontinued_checkout();

header('Cache-Control: no-store, private');
