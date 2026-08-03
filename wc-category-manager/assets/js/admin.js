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

function escapeHtml(t){ return $('<div>').text(t).html(); }

var _ajaxurl = (typeof wccm_vars !== 'undefined' && wccm_vars.ajaxurl) ? wccm_vars.ajaxurl : (typeof ajaxurl !== 'undefined' ? ajaxurl : window.location.origin + '/wp-admin/admin-ajax.php');
var _nonce = (typeof wccm_vars !== 'undefined' && wccm_vars.nonce) ? wccm_vars.nonce : '';

// Fallback: if nonce not provided via localized script, read it from the preview button data attribute
if (!_nonce) {
    var $btnFallback = $('#wccm-preview-matches');
    if ($btnFallback.length) {
        var dataNonce = $btnFallback.data('nonce');
        if (dataNonce) _nonce = dataNonce;
    }
}

console.log('wccm ajax url:', _ajaxurl, 'nonce:', _nonce);

if(_ajaxurl){
 $.post(_ajaxurl,{action:'jtc_wccc_tree',_ajax_nonce:_nonce},function(res){
   if(res && res.success) render(res.data);
 });
}

// Preview matches button handler
$('#wccm-preview-matches').on('click', function(){
  const $btn = $(this);
  const nonce = $btn.data('nonce') || _nonce || '';
  const threshold = parseFloat($('#wccm-threshold').val()) || 0.85;
  $btn.prop('disabled', true).text('Loading...');
  console.log('POST payload', {action: 'jtc_wccc_preview_matches', _ajax_nonce: nonce, threshold: threshold});
  $.post(_ajaxurl, {action: 'jtc_wccc_preview_matches', _ajax_nonce: nonce, threshold: threshold}, function(res){
    $btn.prop('disabled', false).text('Preview matches');
    if(res && res.success){
      const data = res.data;
      const container = $('#wccm-preview-results').empty();
      container.append('<div>Found '+data.count+' suggestions (threshold '+data.threshold+')</div>');
      if(data.count>0){
        const table = $("<table class='widefat'><thead><tr><th>A</th><th>B</th><th>Score</th></tr></thead><tbody></tbody></table>");
        data.suggestions.forEach(s=>{
          const row = $('<tr>');
          row.append('<td>'+escapeHtml(s.a.name+' ('+s.a.term_id+')')+'</td>');
          row.append('<td>'+escapeHtml(s.b.name+' ('+s.b.term_id+')')+'</td>');
          row.append('<td>'+s.score+'</td>');
          table.find('tbody').append(row);
        });
        container.append(table);
      }
    } else {
      $('#wccm-preview-results').html('<div class="error">Error: '+(res && res.data ? JSON.stringify(res.data) : 'unknown')+'</div>');
    }
  }).fail(function(xhr, status, err){
    $btn.prop('disabled', false).text('Preview matches');
    let body = xhr.responseText || '';
    try { body = JSON.parse(body); } catch(e) {}
    $('#wccm-preview-results').html('<div class="error">Request failed: '+xhr.status+' - '+status+'<br/>' + JSON.stringify(body) + '</div>');
    console.error('AJAX error', xhr, status, err);
  });
});

// Test AJAX connectivity button (if present)
$('#wccm-test-ajax').on('click', function(){
  const $btn = $(this);
  const nonce = $('#wccm-preview-matches').data('nonce') || _nonce || '';
  $btn.prop('disabled', true).text('Pinging...');
  console.log('Ping payload', {action: 'jtc_wccc_ping', _ajax_nonce: nonce});
  $.post(_ajaxurl, {action: 'jtc_wccc_ping', _ajax_nonce: nonce}, function(res){
    $btn.prop('disabled', false).text('Test AJAX');
    if(res && res.success){
      $('#wccm-preview-results').html('<pre>'+JSON.stringify(res.data,null,2)+'</pre>');
    } else {
      $('#wccm-preview-results').html('<div class="error">Ping failed: '+JSON.stringify(res)+'</div>');
    }
  }).fail(function(xhr){
    $btn.prop('disabled', false).text('Test AJAX');
    let body = xhr.responseText || '';
    try { body = JSON.parse(body); } catch(e) {}
    $('#wccm-preview-results').html('<div class="error">Ping request failed: '+xhr.status+'<br/>'+JSON.stringify(body)+'</div>');
    console.error('Ping error', xhr);
  });
});

$('#wccm-collapse').on('click',()=>$('#wccm-tree-root').hide());
$('#wccm-expand').on('click',()=>$('#wccm-tree-root').show());

});