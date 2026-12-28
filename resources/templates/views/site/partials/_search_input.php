<?php

declare(strict_types=1);

use app\controllers\SiteController;
use yii\helpers\Html;

/**
 * @var string $id
 * @var string $q
 * @var string $url
 * @var string $target
 * @var string $indicator
 */
?>
<textarea name="q" id="<?= $id; ?>" class="form-control input-lg search-input"
    rows="2" maxlength="<?= SiteController::TEXT_MAX_LENGTH; ?>" required autocomplete="off" autofocus
    placeholder="Введите слово или текст" aria-label="Введите слово или текст"
    hx-get="<?= Html::encode($url); ?>"
    hx-trigger="input changed delay:400ms"
    hx-sync="replace"
    hx-target="<?= $target; ?>"
    hx-indicator="<?= $indicator; ?>"><?= Html::encode($q); ?></textarea>
<script>
    (function () {
        const input = document.getElementById('<?= $id; ?>');

        function fitHeight() {
            input.style.height = 'auto';
            input.style.height = (input.scrollHeight + input.offsetHeight - input.clientHeight) + 'px';
        }

        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') e.preventDefault();
        });

        input.addEventListener('input', function () {
            if (/[\r\n]/.test(input.value)) {
                input.value = input.value.replace(/\s*[\r\n]+\s*/g, ' ');
            }
            fitHeight();
        });

        window.addEventListener('resize', function onResize() {
            if (!input.isConnected) {
                window.removeEventListener('resize', onResize);
                return;
            }
            fitHeight();
        });

        input.setSelectionRange(input.value.length, input.value.length);
        fitHeight();
    }());
</script>
