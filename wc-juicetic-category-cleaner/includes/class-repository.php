<?php
if(!defined('ABSPATH')) exit;
class JTC_WCCC_Repository{
 public function rows(){ $terms=get_terms(['taxonomy'=>'product_cat','hide_empty'=>false]); $out=[]; foreach($terms as $t){$out[]=(object)['term_id'=>$t->term_id,'parent'=>$t->parent,'name'=>$t->name,'real_products'=>$t->count,'has_children'=>0];}
 $map=[]; foreach($out as $o){$map[$o->term_id]=$o;} foreach($out as $o){ if($o->parent && isset($map[$o->parent])) $map[$o->parent]->has_children=1; } return $out;}
}
