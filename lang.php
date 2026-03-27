<?php
// lang.php: Simple localization system

function load_lang($lang = 'al') {
    $file = __DIR__ . "/lang_{$lang}.php";
    if (file_exists($file)) {
        return include $file;
    }
    return include __DIR__ . '/lang_al.php'; // fallback
}
