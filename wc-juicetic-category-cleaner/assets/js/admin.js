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
if(typeof WCCM !== 'undefined' && WCCM.admin){
 $.post(WCCM.admin.ajax_url,{action:'jtc_wccc_tree',_ajax_nonce:WCCM.admin.nonce},function(res){
   if(res.success) render(res.data);
 }).fail(function(){ console.error('Error loading category tree'); });
}
$('#wccm-collapse').on('click',()=>$('#wccm-tree-root').hide());
$('#wccm-expand').on('click',()=>$('#wccm-tree-root').show());
});
