<?php
if(!defined('ABSPATH')) exit;
require_once __DIR__.'/class-repository.php'; require_once __DIR__.'/class-tree.php';
class JTC_WCCC_Ajax{
 static function init(){add_action('wp_ajax_jtc_wccc_tree',[__CLASS__,'tree']);}
 static function tree(){check_ajax_referer('jtc_wccc');$t=new JTC_WCCC_Tree(new JTC_WCCC_Repository());wp_send_json_success($t->getTree());}
}
JTC_WCCC_Ajax::init();
