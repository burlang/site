<?php

declare(strict_types=1);

namespace app\components\Translator;

use yii\caching\CacheInterface;

final readonly class CachedTranslator implements TranslatorInterface
{
    private const int TTL = 30 * 24 * 3600;

    public function __construct(
        private TranslatorInterface $translator,
        private CacheInterface $cache,
    ) {}

    public function provider(): TranslationProvider
    {
        return $this->translator->provider();
    }

    public function translateToBuryat(string $text): TranslationResult
    {
        return $this->remember('bua', $text, $this->translator->translateToBuryat(...));
    }

    public function translateToRussian(string $text): TranslationResult
    {
        return $this->remember('ru', $text, $this->translator->translateToRussian(...));
    }

    /**
     * @param callable(string): TranslationResult $translate
     */
    private function remember(string $target, string $text, callable $translate): TranslationResult
    {
        $key = ['translation', $this->provider()->value, $target, $text];
        $cachedText = $this->cache->get($key);

        if (\is_string($cachedText)) {
            return TranslationResult::success($this->provider(), $cachedText);
        }

        $result = $translate($text);
        if ($result->text !== null) {
            $this->cache->set($key, $result->text, self::TTL);
        }

        return $result;
    }
}
