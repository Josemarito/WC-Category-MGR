<?php
namespace WCCM\Admin;
class Dashboard{
 public function __construct(){
  require_once dirname(__DIR__).'/class-admin.php';
  if(class_exists('WCCM')) new \WCCM();
 }
}
