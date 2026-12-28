<?php

declare(strict_types=1);

use app\components\Translator\TranslationResult;
use yii\helpers\Html;
use yii\web\View;

/**
 * @var View $this
 * @var TranslationResult|null $translation
 */
?>
<?php if ($translation !== null): ?>
    <div class="translation">
        <div class="translation__provider"><?= $this->render('_translation_provider', ['provider' => $translation->provider]); ?></div>
        <span class="translation__text"><?= Html::encode((string)$translation->text); ?></span>
    </div>
<?php endif; ?>
