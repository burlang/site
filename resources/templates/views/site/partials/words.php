<?php

declare(strict_types=1);

use app\components\Translator\TranslationProvider;
use app\models\BuryatWord;
use app\models\RussianWord;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\View;

/**
 * @var View $this
 * @var string $q
 * @var BuryatWord[]|RussianWord[] $words
 * @var string $translateRoute
 */
?>
<?php if ($q !== ''): ?>
    <div class="search-results">
        <?php if ($words): ?>
            <?php foreach ($words as $word): ?>
                <div class="word-card">
                    <div class="word-card__term"><?= Html::encode($word->name); ?></div>
                    <div class="word-card__translations">
                        <?php foreach ($word->translations as $t): ?>
                            <span class="word-card__translation"><?= Html::encode($t->name); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="search-empty">В нашем словаре ничего не найдено</div>
        <?php endif; ?>

        <button type="button" id="translate-trigger" class="btn-translate"
            hx-on:click="this.hidden=true; this.nextElementSibling.hidden=false">
            Перевести в
            <?= $this->render('_translation_provider', ['provider' => TranslationProvider::Yandex]); ?>
            и
            <?= $this->render('_translation_provider', ['provider' => TranslationProvider::Google]); ?>
        </button>

        <div class="translations" aria-live="polite" hidden>
            <?php foreach ([TranslationProvider::Yandex, TranslationProvider::Google] as $provider): ?>
                <div class="translation is-pending"
                    hx-post="<?= Html::encode(Url::to([$translateRoute, 'q' => $q, 'provider' => $provider->value])); ?>"
                    hx-trigger="click from:#translate-trigger"
                    hx-swap="outerHTML"
                    hx-sync="drop">
                    <div class="translation__provider"><?= $this->render('_translation_provider', ['provider' => $provider]); ?></div>
                    <span class="translation__skeleton"></span>
                    <span class="translation__error">Не удалось перевести</span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>
