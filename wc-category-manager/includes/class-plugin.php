<?php
if(!defined('ABSPATH')) exit;

class JTC_WCCC_Plugin{
    public function __construct(){
        require_once __DIR__.'/class-admin.php';
        new WCCM();
    }
}
