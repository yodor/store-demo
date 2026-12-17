<?php
//sparkstore/lib on the include path and in the loader locations (prefix 'store')
Spark::IncludePath(Spark::PathParts(Spark::Get(Config::SPARKBOX_PATH), "..", 'sparkstore', "lib"), "store");

//boot sparkstore
include_once("sparkstore.php");

//the store features of the site (shop, fast_order; none: a catalog) - the manifest block

//manifest: begin - from config/manifest.php: change the manifest, then deploy.php --update --write
Features::Enable("shop", "fast_order");
//manifest: end
