<?php

declare(strict_types=1);

namespace app\controllers;

use app\components\Translator\TranslationProvider;
use app\components\Translator\TranslationResult;
use app\components\Translator\Translators;
use app\models\BuryatWord;
use app\models\RussianWord;
use Yii;
use yii\filters\VerbFilter;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\ErrorAction;

class SiteController extends Controller
{
    public const int TEXT_MAX_LENGTH = 500;
    private const int SEARCH_LIMIT = 5;

    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
        ];
    }

    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'index' => ['GET'],
                    'contacts' => ['GET'],
                    'russian-words-form' => ['GET'],
                    'buryat-words-form' => ['GET'],
                    'find-russian-words' => ['GET'],
                    'find-buryat-words' => ['GET'],
                    'translate-russian' => ['POST'],
                    'translate-buryat' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        return $this->render('index');
    }

    public function actionContacts(): string
    {
        return $this->render('contacts');
    }

    public function actionBuryatWordsForm(string $q = ''): string
    {
        return $this->renderPartial('partials/buryat_words_form', [
            'q' => $q,
            'results' => trim($q) !== '' ? $this->actionFindBuryatWords($q) : '',
        ]);
    }

    public function actionRussianWordsForm(string $q = ''): string
    {
        return $this->renderPartial('partials/russian_words_form', [
            'q' => $q,
            'results' => trim($q) !== '' ? $this->actionFindRussianWords($q) : '',
        ]);
    }

    public function actionFindRussianWords(string $q): string
    {
        $q = trim($q);
        $words = RussianWord::find()
            ->with('translations')
            ->filterWhere(['like', 'name', addcslashes($q, '%_\\') . '%', false])
            ->orderBy('name')
            ->limit(self::SEARCH_LIMIT)
            ->all();

        return $this->renderPartial('partials/words', [
            'q' => $q,
            'words' => $words,
            'translateRoute' => '/site/translate-russian',
        ]);
    }

    public function actionFindBuryatWords(string $q): string
    {
        $q = trim($q);
        $words = BuryatWord::find()
            ->with('translations')
            ->filterWhere(['like', 'name', addcslashes($q, '%_\\') . '%', false])
            ->orderBy('name')
            ->limit(self::SEARCH_LIMIT)
            ->all();

        return $this->renderPartial('partials/words', [
            'q' => $q,
            'words' => $words,
            'translateRoute' => '/site/translate-buryat',
        ]);
    }

    public function actionTranslateRussian(string $q, string $provider, Translators $translators): string
    {
        $translator = $translators->get($this->parseProvider($provider));

        return $this->renderTranslation($q, $translator->translateToBuryat(...));
    }

    public function actionTranslateBuryat(string $q, string $provider, Translators $translators): string
    {
        $translator = $translators->get($this->parseProvider($provider));

        return $this->renderTranslation($q, $translator->translateToRussian(...));
    }

    private function parseProvider(string $provider): TranslationProvider
    {
        return TranslationProvider::tryFrom($provider)
            ?? throw new BadRequestHttpException("Unsupported provider: {$provider}");
    }

    /**
     * @param callable(string): TranslationResult $translate
     */
    private function renderTranslation(string $q, callable $translate): string
    {
        $q = trim($q);
        if (mb_strlen($q) > self::TEXT_MAX_LENGTH) {
            throw new BadRequestHttpException('Text is too long');
        }

        $translation = $q !== '' ? $translate($q) : null;
        if ($translation?->error !== null) {
            Yii::warning("Translation failed, {$translation->provider->value}: {$translation->error}", __METHOD__);
            $this->response->statusCode = 502;

            return '';
        }

        return $this->renderPartial('partials/translation_card', ['translation' => $translation]);
    }
}
