<?php

declare(strict_types=1);

namespace app\components\Translator;

use Symfony\Contracts\HttpClient\Exception\DecodingExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class YandexTranslator implements TranslatorInterface
{
    public function __construct(
        private readonly HttpClientInterface $client,
        private readonly string $apiKey,
    ) {}

    public function provider(): TranslationProvider
    {
        return TranslationProvider::Yandex;
    }

    public function translateToBuryat(string $text): TranslationResult
    {
        return $this->translate($text, 'ru', 'bua');
    }

    public function translateToRussian(string $text): TranslationResult
    {
        return $this->translate($text, 'bua', 'ru');
    }

    private function translate(string $text, string $source, string $target): TranslationResult
    {
        if ($this->apiKey === '') {
            return TranslationResult::error($this->provider(), 'API ключ не настроен');
        }

        try {
            $response = $this->client->request('POST', 'https://translate.api.cloud.yandex.net/translate/v2/translate', [
                'headers' => ['Authorization' => "Api-Key {$this->apiKey}"],
                'json' => ['texts' => [$text], 'sourceLanguageCode' => $source, 'targetLanguageCode' => $target],
            ]);

            $data = $response->toArray(false);
            $translated = $data['translations'][0]['text'] ?? null;

            if (!\is_string($translated)) {
                $message = $data['message'] ?? null;

                return TranslationResult::error($this->provider(), \is_string($message) ? $message : 'Неизвестная ошибка');
            }

            return TranslationResult::success($this->provider(), $translated);
        } catch (TransportExceptionInterface $e) {
            return TranslationResult::error($this->provider(), 'Ошибка сети');
        } catch (DecodingExceptionInterface $e) {
            return TranslationResult::error($this->provider(), 'Некорректный ответ сервиса');
        }
    }
}
