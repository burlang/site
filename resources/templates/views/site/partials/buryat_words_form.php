<?php

declare(strict_types=1);

use yii\helpers\Url;
use yii\web\View;
use yii\widgets\ActiveForm;

/**
 * @var View $this
 * @var string $q
 * @var string $results
 */
?>
<div class="search-panel" id="buryat-words-form">
    <div class="search-panel__header">
        <?= $this->render('_direction_tabs', ['fromBuryat' => true]); ?>
        <?php $form = ActiveForm::begin([
            'action' => ['/site/find-buryat-words'],
            'method' => 'get',
            'options' => ['class' => 'search-panel__form'],
        ]); ?>
        <?= $this->render('_search_input', [
            'id' => 'bur-search',
            'q' => $q,
            'url' => Url::to(['/site/find-buryat-words']),
            'target' => '#buryat-words',
            'indicator' => '#bur-indicator',
        ]); ?>
        <?php ActiveForm::end(); ?>
        <div class="search-panel__letters" role="group" aria-label="Бурятские буквы">
            <button type="button" class="btn btn-default bur-letter">ү</button>
            <button type="button" class="btn btn-default bur-letter">һ</button>
            <button type="button" class="btn btn-default bur-letter">ө</button>
        </div>
    </div>
    <div id="bur-indicator" class="htmx-indicator search-indicator"></div>
    <div id="buryat-words" class="search-panel__results"><?= $results; ?></div>
</div>
