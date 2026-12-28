<?php

declare(strict_types=1);

use app\components\Translator\TranslationProvider;

/**
 * @var TranslationProvider $provider
 */
?>
<?php if ($provider === TranslationProvider::Yandex): ?>
    <span class="translation-provider"><span style="color:#FC3F1D">Yandex</span></span>
<?php else: ?>
    <span class="translation-provider"><span style="color:#4285f4">G</span><span style="color:#ea4335">o</span><span style="color:#fbbc05">o</span><span style="color:#4285f4">g</span><span style="color:#34a853">l</span><span style="color:#ea4335">e</span></span>
<?php endif; ?>
