<?php
//the settings of the site - the block from config/manifest.php; secrets and computed values below it
include_once("config.php");

//manifest: begin - from config/manifest.php: change the manifest, then deploy.php --update --write
Spark::Set(Config::SITE_TITLE, "Демо Магазин");
Spark::Set(Config::DEFAULT_LOCALE, "bg-bg");
Spark::Set(Config::THEME, "light");
Spark::Set(Config::DB_ENABLED, true);
Spark::Set(Config::TRANSLATOR_ENABLED, false);
Spark::Set(Config::TIMEZONE, "Europe/Sofia");
Spark::Set(Config::EMAIL_DOMAIN_CHECK, true);
Spark::Set(Config::PHPMAILER_ENABLED, true);
Spark::Set(Config::MAIL_ACCENT_COLOR, "#8a3b12");
Spark::Set(Config::DEFAULT_SERVICE_NAME, "Демо Магазин");
Spark::Set(Config::DEFAULT_SERVICE_EMAIL, "info@saturnosoft.org");
//manifest: end