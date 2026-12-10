<?php /** @var array $page */ ?>
<!DOCTYPE html>
<html lang="<?= LANG ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page['title'] ? $page['title'] . ' · ' . SITE_NAME : SITE_NAME . ' · Gen I–V') ?></title>
<?php $pageUrl = site_url() . strtok($_SERVER['REQUEST_URI'] ?? '/', '?'); ?>
<?php if ($page['noindex']): ?>
<meta name="robots" content="noindex, nofollow">
<?php endif; ?>
<meta name="description" content="<?= e(t('site.description')) ?>">
<link rel="icon" href="<?= asset('img/favicon.svg') ?>" type="image/svg+xml">
<link rel="icon" href="<?= asset('img/favicon-32.png') ?>" type="image/png" sizes="32x32">
<link rel="apple-touch-icon" href="<?= asset('img/apple-touch-icon.png') ?>">
<meta name="theme-color" content="#12141a">
<!-- Link preview (WhatsApp, Telegram, Discord, social networks) -->
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
<meta property="og:title" content="<?= e($page['title'] ? $page['title'] . ' · ' . SITE_NAME : SITE_NAME) ?>">
<meta property="og:description" content="<?= e(t('site.description')) ?>">
<meta property="og:url" content="<?= e($pageUrl) ?>">
<meta property="og:image" content="<?= e(site_url() . '/assets/img/og-image.jpg') ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="<?= ['it' => 'it_IT', 'en' => 'en_US', 'fr' => 'fr_FR', 'de' => 'de_DE', 'es' => 'es_ES', 'pt' => 'pt_BR'][LANG] ?? 'en_US' ?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="stylesheet" href="<?= asset('css/base.css') ?>">
<?php foreach ($page['css'] as $css): ?>
<link rel="stylesheet" href="<?= asset($css) ?>">
<?php endforeach; ?>
</head>
<body>
<div id="bg" aria-hidden="true"></div>
<header class="site">
 <div class="topbar">
  <a href="<?= e(KOFI_URL) ?>" class="kofi-btn" target="_blank" rel="noopener">
    <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M3 6h14v7a5 5 0 0 1-5 5H8a5 5 0 0 1-5-5zm14 2h1.5a3 3 0 0 1 0 6H17v-2h1.5a1 1 0 0 0 0-2H17z"/><path fill="#ff5e5b" d="M10 15.5 7.4 13a1.6 1.6 0 0 1 2.6-1.9 1.6 1.6 0 0 1 2.6 1.9z"/></svg>
    <span><?= e(t('header.kofi')) ?></span>
  </a>
  <div class="top-right">
   <div class="lang-menu">
    <button type="button" id="langBtn" class="lang-btn" aria-haspopup="true" aria-expanded="false" aria-controls="langList"
            aria-label="<?= e(t('header.language')) ?>" title="<?= e(t('header.language')) ?>">
      <img src="<?= asset('img/flags/' . LANG . '.svg') ?>" alt="" width="24" height="16">
      <span><?= strtoupper(LANG) ?></span>
      <svg viewBox="0 0 10 6" width="10" height="6" aria-hidden="true"><path fill="currentColor" d="M0 0h10L5 6z"/></svg>
    </button>
    <ul id="langList" class="lang-list" role="menu" hidden>
<?php foreach (LANGS as $code => $name): ?>
      <li role="none"><button type="button" role="menuitem" lang="<?= $code ?>" data-lang="<?= $code ?>"<?= $code === LANG ? ' aria-current="true"' : '' ?>>
        <img src="<?= asset("img/flags/$code.svg") ?>" alt="" width="24" height="16"> <?= e($name) ?></button></li>
<?php endforeach; ?>
    </ul>
   </div>
   <button type="button" id="settingsBtn" class="icon-btn" aria-label="<?= e(t('settings.button')) ?>" title="<?= e(t('settings.button')) ?>">
    <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="M19.4 13a7.5 7.5 0 0 0 0-2l2.1-1.6-2-3.5-2.5 1a7.6 7.6 0 0 0-1.7-1L15 3.3h-4l-.4 2.6a7.6 7.6 0 0 0-1.7 1l-2.5-1-2 3.5L6.6 11a7.5 7.5 0 0 0 0 2l-2.1 1.6 2 3.5 2.5-1a7.6 7.6 0 0 0 1.7 1l.4 2.6h4l.4-2.6a7.6 7.6 0 0 0 1.7-1l2.5 1 2-3.5zM13 15.5a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7z" transform="translate(-1 0)"/></svg>
   </button>
  </div>
 </div>
  <a href="/" class="home-link"><img class="logo" src="<?= asset('img/logo.png') ?>" alt="<?= e(SITE_NAME) ?>" width="270" height="155"></a>
  <p class="sub"><?= e(t('site.tagline')) ?></p>
  <nav class="games" aria-label="<?= e(t('nav.aria')) ?>">
    <a href="/" class="<?= $page['active'] === null ? 'active' : '' ?>"><?= e(t('nav.home')) ?></a>
<?php foreach (GAMES as $slug => $g): if (!$g['enabled']) continue; ?>
    <a href="/<?= e($slug) ?>/" class="<?= $page['active'] === $slug ? 'active' : '' ?>"><?= e(game_title($slug)) ?></a>
<?php endforeach; ?>
  </nav>
</header>
<main>
