<?php
if(!defined('ABSPATH')) exit;
class JTC_WCCC_Cleaner{
 private $repo;
 function __construct($r){$this->repo=$r;}
 function rows(){return $this->repo->rows();}
 function delete(array $ids){
  foreach(array_map('intval',$ids) as $id){
    if(!$this->repo->childCount($id) && !$this->repo->realCount($id)){
      $this->repo->deleteTerm($id);
    }
  }
 }
}