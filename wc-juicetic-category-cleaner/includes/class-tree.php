<?php
if(!defined('ABSPATH')) exit;
class JTC_WCCC_Tree{
 private $repo;
 function __construct($r){$this->repo=$r;}
 function getTree(){
  $rows=$this->repo->rows(); $nodes=[]; $tree=[];
  foreach($rows as $r){$r->children=[];$nodes[$r->term_id]=$r;}
  foreach($nodes as $id=>$n){ if($n->parent && isset($nodes[$n->parent])){$nodes[$n->parent]->children[]=$n;} else {$tree[]=$n;}}
  return $tree;
 }
}
