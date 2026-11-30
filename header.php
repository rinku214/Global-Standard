<!DOCTYPE html>
<html lang="js">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex" />

  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />

  <title>Global Standard</title>

  <?php wp_head() ?>
</head>

<body>
  <header class="header">
    <div class="header-inner">
      <h1 class="header-logo">
        <a href="<?php echo home_url(); ?>">Global<span class="header-logo_right">Standard</span></a>
      </h1>
      <nav class="header-nav">
        <div class="header-nav-texts">
          <a href="<?php echo home_url(); ?>" class="header-link">トップ</a>
          <a href="<?php echo home_url('/about/'); ?>" class="header-link">当社について</a>
          <a href="<?php echo home_url('/service/'); ?>" class="header-link">サービス</a>
          <a href="<?php echo home_url('/case/'); ?>" class="header-link">導入事例</a>
          <a href="<?php echo home_url('/news/'); ?>" class="header-link">お知らせ</a>
        </div>
        <div class="header-nav-buttons">
          <a href="<?php echo home_url('/download/'); ?>" class="button_border drawer_button-border">資料ダウンロード</a>
          <a href="<?php echo home_url('/contact/'); ?>" class="button_bg drawer_button-bg">お問い合わせ</a>
        </div>
      </nav>

      <button id="js-drawer-icon" class="header-open drawer-icon">
        <span class="drawer-icon-bar"></span>
        <span class="drawer-icon-bar"></span>
        <span class="drawer-icon-bar"></span>
      </button>
    </div>
  </header>

  <div id="js-drawer-content" class="drawer-content">
    <nav class="drawer-content-menu">
      <div class="header-nav-texts">
        <a href="<?php echo home_url(); ?>" class="drawer-content-link">トップ</a>
        <a href="<?php echo home_url('/about/'); ?>" class="drawer-content-link">当社について</a>
        <a href="<?php echo home_url('/service/'); ?>" class="drawer-content-link">サービス</a>
        <a href="<?php echo home_url('/case/'); ?>" class="drawer-content-link">導入事例</a>
        <a href="<?php echo home_url('/news/'); ?>" class="drawer-content-link">お知らせ</a>
      </div>
      <div class="header-nav-buttons">
        <a href="<?php echo home_url('/download/'); ?>" class="button_border drawer_button-border">資料ダウンロード</a>
        <a href="<?php echo home_url('/contact/'); ?>" class="button_bg drawer_button-bg">お問い合わせ</a>
      </div>
    </nav>
  </div>