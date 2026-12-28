<?php

declare(strict_types=1);

namespace app\components\Translator;

interface TranslatorInterface
{
    public function provider(): TranslationProvider;

    public function translateToBuryat(string $text): TranslationResult;

    public function translateToRussian(string $text): TranslationResult;
}
