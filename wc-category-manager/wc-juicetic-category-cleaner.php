<?php
/*
Plugin Name: WC Category Manager
Description: Professional WooCommerce Category Manager.
Version: 2.3.0-beta2
Author: Juicetic
*/
if(!defined('ABSPATH')) exit;
require_once __DIR__.'/includes/Core/Autoloader.php';
WCCM\Core\Autoloader::register();
$plugin=new WCCM\Core\Plugin();
$plugin->boot();
