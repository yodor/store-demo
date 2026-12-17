<?php
//
// The site init - every module request, before the init.php of the module: the store setup of the site and
// its frame (StoreFrame - the sections of StorePage: header, menu, footer ...).
//
include_once("store/components/frame/StoreFrame.php");

//the site css (the site layer)
StoreFrame::Stylesheet(Spark::Get(Config::LOCAL) . "/css/site.css");

//manifest: begin - from config/manifest.php: change the manifest, then deploy.php --update --write
//every catalog part on (brands, sections, classes, variants)
//manifest: end
