<?php
// Simple session-based i18n. Usage: echo t('Login');
// Untranslated strings fall back to their English source text.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['lang']) || !in_array($_SESSION['lang'], ['en', 'fr'], true)) {
    $_SESSION['lang'] = 'en';
}

$GLOBALS['__LANG'] = ($_SESSION['lang'] === 'fr')
    ? require __DIR__ . '/fr.php'
    : [];

function t($text) {
    return $GLOBALS['__LANG'][$text] ?? $text;
}

function lang_switcher($basePath = '') {
    $current = $_SESSION['lang'];
    echo '<span class="lang-switcher">';
    echo '<a href="' . $basePath . 'lang-switch.php?lang=fr" class="lang-pill' . ($current === 'fr' ? ' active' : '') . '"><span class="flag">&#127467;&#127479;</span>FR</a>';
    echo '<a href="' . $basePath . 'lang-switch.php?lang=en" class="lang-pill' . ($current === 'en' ? ' active' : '') . '"><span class="flag">&#127468;&#127463;</span>EN</a>';
    echo '</span>';
}
