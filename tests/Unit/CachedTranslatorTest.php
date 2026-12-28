<?php

declare(strict_types=1);

use app\components\Translator\CachedTranslator;
use app\components\Translator\GoogleTranslator;
use app\components\Translator\TranslationProvider;
use app\components\Translator\YandexTranslator;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use yii\caching\ArrayCache;

function yandexResponse(string $text): MockResponse
{
    return new MockResponse((string)json_encode(['translations' => [['text' => $text]]]));
}

it('requests the same translation only once', function (): void {
    $client = new MockHttpClient([yandexResponse('Сайн байна')]);
    $translator = new CachedTranslator(new YandexTranslator($client, 'key'), new ArrayCache());

    $translator->translateToBuryat('Привет');
    $result = $translator->translateToBuryat('Привет');

    expect($result->text)->toBe('Сайн байна');
    expect($result->provider)->toBe(TranslationProvider::Yandex);
    expect($client->getRequestsCount())->toBe(1);
});

it('does not cache errors', function (): void {
    $client = new MockHttpClient([
        new MockResponse((string)json_encode(['message' => 'Quota exceeded'])),
        yandexResponse('Сайн байна'),
    ]);
    $translator = new CachedTranslator(new YandexTranslator($client, 'key'), new ArrayCache());

    expect($translator->translateToBuryat('Привет')->error)->toBe('Quota exceeded');
    expect($translator->translateToBuryat('Привет')->text)->toBe('Сайн байна');
    expect($client->getRequestsCount())->toBe(2);
});

it('caches directions and providers separately', function (): void {
    $cache = new ArrayCache();
    $yandex = new CachedTranslator(
        new YandexTranslator(new MockHttpClient([yandexResponse('to buryat'), yandexResponse('to russian')]), 'key'),
        $cache,
    );
    $google = new CachedTranslator(
        new GoogleTranslator(new MockHttpClient([
            new MockResponse((string)json_encode(['data' => ['translations' => [['translatedText' => 'google']]]])),
        ]), 'key'),
        $cache,
    );

    expect($yandex->translateToBuryat('аба')->text)->toBe('to buryat');
    expect($yandex->translateToRussian('аба')->text)->toBe('to russian');
    expect($google->translateToBuryat('аба')->text)->toBe('google');
});
