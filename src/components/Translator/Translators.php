<?php

declare(strict_types=1);

namespace app\components\Translator;

final readonly class Translators
{
    public function __construct(
        private TranslatorInterface $google,
        private TranslatorInterface $yandex,
    ) {}

    public function get(TranslationProvider $provider): TranslatorInterface
    {
        return match ($provider) {
            TranslationProvider::Google => $this->google,
            TranslationProvider::Yandex => $this->yandex,
        };
    }
}
