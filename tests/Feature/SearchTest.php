<?php

declare(strict_types=1);

it('treats like wildcards in the query as plain text', function (string $path, string $query): void {
    $response = httpClient()->request('GET', $path, ['query' => ['q' => $query]]);

    expect($response->getStatusCode())->toBe(200);
    expect($response->getContent())->toContain('В нашем словаре ничего не найдено');
})->with(['/site/find-buryat-words', '/site/find-russian-words'])->with(['%', '_', '\\']);
