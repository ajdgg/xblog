<?php

global $Parsedown;
$Parsedown = new XBlog\Markdown();
// $Parsedown->setSafeMode(true);

global $purifier;
$Purifierconfig = HTMLPurifier_Config::createDefault();
$purifier = new HTMLPurifier($Purifierconfig);
