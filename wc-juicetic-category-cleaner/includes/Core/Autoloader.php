<?php
namespace WCCM\Core;
class Autoloader{
 public static function register(){spl_autoload_register(function($c){
 if(strpos($c,'WCCM\\')!==0)return;
 $r=str_replace('WCCM\\','',$c);
 $p=__DIR__.'/../'.str_replace('\\','/',$r).'.php';
 if(file_exists($p)) require $p;
 });}
}
