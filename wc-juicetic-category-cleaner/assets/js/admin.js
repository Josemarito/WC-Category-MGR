jQuery(function($){
function render(rows){
 const root=$('#wccm-tree-root').empty();
 rows.forEach(r=>{
  const li=$('<li>');
  const cb=$('<input type="checkbox" class="wccm-select">').val(r.term_id);
  const t=$('<span class="label">').text(' '+r.name+' ('+r.real_products+')');
  li.append(cb).append(t);
  root.append(li);
 });
}
if(typeof ajaxurl!=='undefined'){
 $.post(ajaxurl,{action:'jtc_wccc_tree',_ajax_nonce:'jtc_wccc'},function(res){
   if(res.success) render(res.data);
 });
}
$('#wccm-collapse').on('click',()=>$('#wccm-tree-root').hide());
$('#wccm-expand').on('click',()=>$('#wccm-tree-root').show());
});