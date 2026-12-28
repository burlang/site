<?php

declare(strict_types=1);

use yii\helpers\Url;

/**
 * @var bool $fromBuryat
 */
$tabs = [
    ['label' => 'Бурятский → Русский', 'route' => 'site/buryat-words-form', 'active' => $fromBuryat],
    ['label' => 'Русский → Бурятский', 'route' => 'site/russian-words-form', 'active' => !$fromBuryat],
];
?>
<div class="direction-tabs" role="group" aria-label="Направление перевода">
    <?php foreach ($tabs as $tab): ?>
        <?php if ($tab['active']): ?>
            <button type="button" class="direction-tabs__item is-active" aria-pressed="true"><?= $tab['label']; ?></button>
        <?php else: ?>
            <button type="button" class="direction-tabs__item" aria-pressed="false"
                hx-get="<?= Url::to([$tab['route']]); ?>"
                hx-target="closest .search-panel"
                hx-swap="outerHTML"
                hx-sync="drop"
                hx-include="<?= $fromBuryat ? '#bur-search' : '#rus-search'; ?>"><?= $tab['label']; ?></button>
        <?php endif; ?>
    <?php endforeach; ?>
</div>
