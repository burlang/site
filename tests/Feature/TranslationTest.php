<?php

declare(strict_types=1);

it('rejects a text longer than the limit', function (): void {
    $page = httpClient()->request('GET', '/');
    preg_match('/name="csrf-token" content="([^"]+)"/', $page->getContent(), $token);
    $cookies = array_map(static fn (string $cookie) => explode(';', $cookie)[0], $page->getHeaders()['set-cookie'] ?? []);

    $response = httpClient()->request('POST', '/site/translate-russian', [
        'query' => ['q' => str_repeat('я', 501), 'provider' => 'yandex'],
        'headers' => ['Cookie' => implode('; ', $cookies), 'X-CSRF-Token' => html_entity_decode($token[1] ?? '')],
    ]);

    expect($response->getStatusCode())->toBe(400);
    expect($response->getContent(false))->toContain('Text is too long');
});
