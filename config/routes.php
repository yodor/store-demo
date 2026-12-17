<?php
//the modules of the site by their address folder - the root index.php (Module::Route)

//manifest: begin - from config/manifest.php: change the manifest, then deploy.php --update --write
Module::AddRoute("news");
Module::AddRoute("faq");
//manifest: end
