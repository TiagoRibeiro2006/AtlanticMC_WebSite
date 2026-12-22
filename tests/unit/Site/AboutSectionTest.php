<?php

declare(strict_types=1);

$homeTemplate = file_get_contents($root . '/templates/home/page.php');
$footerTemplate = file_get_contents($root . '/templates/layout/footer.php');

$assert(
    is_string($homeTemplate)
        && str_contains($homeTemplate, 'aria-labelledby="home-about-title"')
        && str_contains($homeTemplate, 'home.about_community_text')
        && str_contains($homeTemplate, "route_url('rules')")
        && is_string($footerTemplate)
        && str_contains($footerTemplate, 'footer-grid')
        && str_contains($footerTemplate, 'footer-bottom'),
    'The homepage explains the server and the shared footer groups navigation and legal links.'
);
