<?php
//the store settings of the site - the block from config/manifest.php
include_once("storeconfig.php");

//manifest: begin - from config/manifest.php: change the manifest, then deploy.php --update --write
Spark::Set(StoreConfig::ORDER_EMAIL, "orders@store-demo.saturnosoft.org");
Spark::Set(StoreConfig::DEFAULT_CURRENCY, "EUR");
Spark::Set(StoreConfig::DEFAULT_CURRENCY_SYMBOL, "&euro;");
//manifest: end
