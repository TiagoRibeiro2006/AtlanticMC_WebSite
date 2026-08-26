<?php

declare(strict_types=1);

function store_is_discontinued(): bool
{
    return (bool) config('app.store_discontinued', true);
}

function discontinued_checkout_snapshot(array $recipient, array $summary): array
{
    $items = [];

    foreach ($summary['items'] as $item) {
        $localizedProduct = localized_product($item['product']);
        $items[] = [
            'name' => trim((string) ($localizedProduct['name'] ?? '')),
            'quantity' => (int) $item['quantity'],
            'line_total_cents' => (int) $item['line_total_cents'],
        ];
    }

    return [
        'recipient' => [
            'username' => (string) $recipient['username'],
            'platform' => (string) $recipient['platform'],
        ],
        'items' => $items,
        'subtotal_cents' => (int) $summary['subtotal_cents'],
        'discount_cents' => (int) $summary['discount_cents'],
        'total_cents' => (int) $summary['total_cents'],
        'currency' => (string) config('app.currency'),
        'validated_at' => time(),
    ];
}

function remember_discontinued_checkout(array $recipient, array $summary): void
{
    $_SESSION['discontinued_checkout'] = discontinued_checkout_snapshot($recipient, $summary);
}

function current_discontinued_checkout(): ?array
{
    $snapshot = $_SESSION['discontinued_checkout'] ?? null;

    if (
        !is_array($snapshot)
        || !is_array($snapshot['recipient'] ?? null)
        || !is_array($snapshot['items'] ?? null)
        || !isset($snapshot['recipient']['username'], $snapshot['recipient']['platform'])
        || !isset($snapshot['subtotal_cents'], $snapshot['discount_cents'], $snapshot['total_cents'])
    ) {
        return null;
    }

    return $snapshot;
}

function start_checkout(): array
{
    $summary = cart_summary();

    if ($summary['items'] === []) {
        throw new InvalidArgumentException(t('messages.cart_empty'));
    }

    $recipient = current_minecraft_recipient();

    if ($recipient === null) {
        throw new RuntimeException(t('messages.recipient_required_first'));
    }

    if (store_is_discontinued()) {
        remember_discontinued_checkout($recipient, $summary);

        return [
            'redirect_url' => route_path('discontinued'),
            'external' => false,
            'message' => null,
            'order_token' => null,
        ];
    }

    if (!tebex_is_configured() && !(bool) config('app.allow_test_orders', false)) {
        throw new RuntimeException(t('messages.payment_unavailable'));
    }

    $order = create_order($recipient, $summary);
    $orderToken = (string) $order['public_token'];
    $_SESSION['last_order_token'] = $orderToken;

    if (tebex_is_configured()) {
        try {
            $tebex = tebex_create_checkout($order, $summary['items']);
            update_order_provider(
                (int) $order['id'],
                (string) $tebex['reference'],
                (string) $tebex['checkout_url'],
                (int) $tebex['total_cents'],
                (string) $tebex['currency']
            );
        } catch (Throwable $error) {
            mark_order_status_by_token($orderToken, 'checkout_failed');
            throw $error;
        }

        cart_clear();

        return [
            'redirect_url' => $tebex['checkout_url'],
            'external' => true,
            'message' => null,
            'order_token' => $orderToken,
        ];
    }

    cart_clear();

    return [
        'redirect_url' => route_path('success', ['order' => $orderToken]),
        'external' => false,
        'message' => t('messages.test_order_created'),
        'order_token' => $orderToken,
    ];
}
