<?php

declare(strict_types=1);

$assert(
    store_is_discontinued()
        && route_path('discontinued') === 'discontinued'
        && is_file($root . '/controllers/Site/discontinued.php')
        && is_file($root . '/public_html/discontinued.php')
        && is_file($root . '/templates/site/discontinued.php')
        && is_file($root . '/public_html/css/pages/discontinued.css'),
    'Discontinued mode is safe by default and exposes a dedicated storefront destination.'
);

$recipient = [
    'username' => 'DemoPlayer',
    'platform' => 'java',
];
$summary = [
    'items' => [
        [
            'product' => [
                'name' => 'VIP Demo',
            ],
            'quantity' => 2,
            'line_total_cents' => 1500,
        ],
    ],
    'subtotal_cents' => 1500,
    'discount_cents' => 300,
    'total_cents' => 1200,
];
$snapshot = discontinued_checkout_snapshot($recipient, $summary);
$assert(
    $snapshot['recipient'] === $recipient
        && $snapshot['items'][0]['quantity'] === 2
        && $snapshot['items'][0]['line_total_cents'] === 1500
        && $snapshot['subtotal_cents'] === 1500
        && $snapshot['discount_cents'] === 300
        && $snapshot['total_cents'] === 1200
        && $snapshot['currency'] === 'EUR'
        && is_int($snapshot['validated_at']),
    'The discontinued checkout keeps a sanitized local preview of the validated purchase.'
);

$_SESSION['discontinued_checkout'] = $snapshot;
$assert(
    current_discontinued_checkout() === $snapshot,
    'The validated checkout preview can be recovered without creating a provider order.'
);
unset($_SESSION['discontinued_checkout']);

$checkoutSource = file_get_contents($root . '/app/Store/Commerce/checkout.php');
$discontinuedPosition = is_string($checkoutSource) ? strpos($checkoutSource, 'if (store_is_discontinued())') : false;
$orderPosition = is_string($checkoutSource) ? strpos($checkoutSource, '$order = create_order') : false;
$tebexPosition = is_string($checkoutSource) ? strpos($checkoutSource, 'tebex_create_checkout') : false;
$assert(
    $discontinuedPosition !== false
        && $orderPosition !== false
        && $tebexPosition !== false
        && $discontinuedPosition < $orderPosition
        && $discontinuedPosition < $tebexPosition,
    'Discontinued checkout exits before creating an order or contacting Tebex.'
);

$checkoutPageSource = file_get_contents($root . '/public_html/checkout.php');
$assert(
    is_string($checkoutPageSource)
        && str_contains($checkoutPageSource, "store_is_discontinued() ? t('checkout.continue_payment')")
        && str_contains($checkoutPageSource, '!store_is_discontinued() && !tebex_is_configured()'),
    'Checkout keeps the normal final action while hiding obsolete provider setup notices in discontinued mode.'
);

$discontinuedTemplateSource = file_get_contents($root . '/templates/site/discontinued.php');
$assert(
    is_string($discontinuedTemplateSource)
        && str_contains($discontinuedTemplateSource, "t('discontinued.no_payment_title')")
        && str_contains($discontinuedTemplateSource, "t('discontinued.preview_note')")
        && str_contains($discontinuedTemplateSource, '$discontinuedCheckout'),
    'The discontinued page clearly states that no payment occurred and can show the validated checkout preview.'
);
