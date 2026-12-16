<?php
/**
 * Рекомендуемые правила 301-редиректов для файла .htaccess в корне сайта,
 * чтобы при переключении со старого шаблона INTEC сохранить весь SEO-вес и не потерять старые ссылки.
 *
 * Добавьте эти строки в .htaccess ПЕРЕД стандартным блоком Bitrix urlrewrite.php:
 */
?>
# --- Редиректы Манасофт 2026 ---
RewriteEngine On
RewriteRule ^promotion/?$ /uslugi/1c/ [R=301,L]
RewriteRule ^promotion/vnedrenie_1s_predpriyatie/?$ /uslugi/1c/ [R=301,L]
RewriteRule ^bitrix24/?$ /uslugi/bitrix24/ [R=301,L]
RewriteRule ^design/?$ /uslugi/oborudovanie/ [R=301,L]
RewriteRule ^portfolio/?$ /#cases [R=301,L]
RewriteRule ^solutions/?$ /uslugi/ [R=301,L]
