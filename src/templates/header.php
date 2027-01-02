<?php

// Output buffering

use PSpell\Config;

ob_start();

// Start using sessions
session_start();

// Require other files
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database-connection.php';
require_once __DIR__ . '/../functions/sql-queries.php';
require_once __DIR__ . '/../functions/string-sanitizer.php';
require_once __DIR__ . '/../../other/sessions.php';
require_once __DIR__ . '/../../other/arrays.php';
require_once __DIR__ . '/../../other/images-placeholder.php';

// Get current date
$currentDate = date('Y/m/d');
?>
<!DOCTYPE html>
<html lang="<?php echo $config['app_lang']; ?>" dir="<?php echo $config['app_dir']; ?>" data-theme="light">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Free lancers website">
  <link rel="stylesheet" href="<?= BASE_URL ?>src/css/output.css">
  <link rel="shortcut icon" href="<?= BASE_URL ?>/public/images/logo.svg" type="image/x-icon">
  <title><?php echo $config['app_name']; ?> | <?php echo $pageTitle; ?></title>
</head>

<body>

  <!-- New navbar -->
  <header>
    <nav class="navbar">
      <a href="<?= BASE_URL ?>index.php" class="nav-title flex items-center gap-3">
        <img src="<?= BASE_URL ?>public/images/logo.svg" alt="logo" class="size-8 md:size-6" />
        <span class="hidden md:inline">لانسرلايفي</span>
      </a>
      <div class="nav-mask close" data-target="#main-navbar"></div>
      <div class="nav-collapse" id="main-navbar">
        <div class="nav-list">
          <a href="<?= BASE_URL ?>index.php" class="nav-link">الرئيسية</a>
          <a href="<?= BASE_URL ?>offers.php" class="nav-link">العروض</a>
          <a href="<?= BASE_URL ?>terms-of-use.php" class="nav-link">الشروط و الاحكام</a>
        </div>
        <hr class="my-4 md:hidden" />
        <div class="nav-list md:ms-auto md:gap-4">
          <?php if (!isset($userInformations)) { ?>
            <a href="<?= BASE_URL ?>login.php" class="button theme-primary xs">تسجيل الدخول</a>
            <a href="<?= BASE_URL ?>register.php" class="nav-link text-center md:text-start">إنشاء حساب</a>
          <?php } ?>
          <button id="theme-toggler" class="bg-hover-active order-first p-3"></button>
        </div>
      </div>
      <div class="nav-list flex-row!">
        <?php if(isset($userInformations)){ ?>
          <?php include __DIR__ . '/../components/user-dropdown.php' ?>
        <?php } ?>
        <button class="nav-toggler ms-0" data-target="#main-navbar">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M2 7.25C2 6.83579 2.33579 6.5 2.75 6.5H21.25C21.6642 6.5 22 6.83579 22 7.25C22 7.66421 21.6642 8 21.25 8H2.75C2.33579 8 2 7.66421 2 7.25ZM2 16.75C2 16.3358 2.33579 16 2.75 16H21.25C21.6642 16 22 16.3358 22 16.75C22 17.1642 21.6642 17.5 21.25 17.5H2.75C2.33579 17.5 2 17.1642 2 16.75Z" fill="black" />
          </svg>
        </button>
      </div>
    </nav>
  </header>
  <!-- New navbar -->

</body>

</html>
