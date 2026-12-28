<?php

use app\widgets\LastNews;
use yii\web\View;

/**
 * @var View $this
 */
$this->registerJs(
    <<<'JS'
        (function () {
            const root = document.getElementById('dictionary-search-form');
            const searchInput = () => root.querySelector('.search-input');
            const searchResults = () => root.querySelector('.search-panel__results');

            function markResults(input, shownText) {
                input.dataset.shownText = shownText;
                searchResults().inert = input.value !== shownText;
            }

            root.addEventListener('input', function (e) {
                const input = e.target;
                if (!input.value.trim()) {
                    searchResults().innerHTML = '';
                    markResults(input, input.value);
                    return;
                }
                markResults(input, input.dataset.shownText ?? input.defaultValue);
            });

            root.addEventListener('click', function (e) {
                if (!e.target.classList.contains('bur-letter')) return;
                const input = searchInput();
                const selected = input.selectionEnd - input.selectionStart;
                if (input.value.length - selected < input.maxLength) {
                    input.setRangeText(e.target.innerText, input.selectionStart, input.selectionEnd, 'end');
                    input.dispatchEvent(new Event('input', {bubbles: true}));
                }
                input.focus();
            });

            root.addEventListener('htmx:before:request', function (e) {
                const source = e.detail.ctx.sourceElement;
                if (source.matches('.search-input')) {
                    e.detail.ctx.searchText = source.value;
                    if (!source.value.trim()) e.preventDefault();
                }
                if (source.matches('.translation')) {
                    source.classList.add('is-pending');
                }
            });

            root.addEventListener('htmx:before:swap', function (e) {
                const {sourceElement: source, searchText} = e.detail.ctx;
                if (source.matches('.search-input')) {
                    if (source.value === searchText) {
                        markResults(source, searchText);
                    } else {
                        e.preventDefault();
                    }
                }
                if (!source.matches('.direction-tabs__item')) return;
                const {value, selectionStart, selectionEnd} = searchInput();
                root.addEventListener('htmx:after:swap', function () {
                    const input = searchInput();
                    if (input.value === value) return;
                    input.value = value;
                    input.setSelectionRange(selectionStart, selectionEnd);
                    input.dispatchEvent(new Event('input', {bubbles: true}));
                }, {once: true});
            });

            function showError(e) {
                const source = e.detail.ctx?.sourceElement;
                if (!source) return;
                if (source.matches('.translation')) {
                    source.classList.remove('is-pending');
                    root.querySelector('#translate-trigger').hidden = false;
                    return;
                }
                if (source.matches('.search-input') && source.value !== e.detail.ctx.searchText) return;
                markResults(searchInput(), searchInput().value);
                searchResults().innerHTML = '<div class="search-empty">Произошла ошибка при загрузке данных</div>';
            }

            root.addEventListener('htmx:response:error', showError);
            root.addEventListener('htmx:error', showError);
        }());
        JS,
    View::POS_END
);
$this->title = app()->name . ' - Русско-Бурятский, Бурятско-Русский электронный словарь';
?>
<div class="site-index">
    <h1 class="sr-only">Русско-бурятский и бурятско-русский словарь</h1>
    <div class="row mt-10">
        <div class="col-sm-8 mb-10">
            <div id="dictionary-search-form">
                <?= $this->render('partials/buryat_words_form', ['q' => '', 'results' => '']); ?>
            </div>
            <?= $this->render('_buryat_word'); ?>
            <div class="text-center mt-20 mb-10">
                Альтернативная версия: <a href="https://buryat-lang.ru" target="_blank" rel="noopener noreferrer">buryat-lang.ru</a>
            </div>
        </div>
        <div class="col-sm-4">
            <?= LastNews::widget(); ?>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-8 mb-10">
            <div class="text-center mt-20 mb-10">
                <a href="https://apps.apple.com/ru/app/burlang/id1669964114" target="_blank" rel="noopener noreferrer">
                    <img src="<?= alias('@web/icon/app-store.svg'); ?>" alt="AppStore" height="40">
                </a>
                <a href="https://play.google.com/store/apps/details?id=burlang.ru" target="_blank" rel="noopener noreferrer">
                    <img src="<?= alias('@web/icon/google-play.svg'); ?>" alt="GooglePlay" height="40">
                </a>
            </div>
        </div>
    </div>
</div>
