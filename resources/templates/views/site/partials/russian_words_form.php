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
<div class="search-panel" id="russian-words-form">
    <div class="search-panel__header">
        <?= $this->render('_direction_tabs', ['fromBuryat' => false]); ?>
        <?php $form = ActiveForm::begin([
            'action' => ['/site/find-russian-words'],
            'method' => 'get',
            'options' => ['class' => 'search-panel__form'],
        ]); ?>
        <?= $this->render('_search_input', [
            'id' => 'rus-search',
            'q' => $q,
            'url' => Url::to(['/site/find-russian-words']),
            'target' => '#russian-words',
            'indicator' => '#rus-indicator',
        ]); ?>
        <?php ActiveForm::end(); ?>
    </div>
    <div id="rus-indicator" class="htmx-indicator search-indicator"></div>
    <div id="russian-words" class="search-panel__results"><?= $results; ?></div>
</div>
