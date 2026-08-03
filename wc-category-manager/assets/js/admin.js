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
var _actionurl = (typeof wccm_vars !== 'undefined' && wccm_vars.actionurl) ? wccm_vars.actionurl : admin_url( 'admin-post.php' );
var _nonce = (typeof wccm_vars !== 'undefined' && wccm_vars.nonce) ? wccm_vars.nonce : '';

// Fallback: if nonce not provided via localized script, read it from the preview button data attribute
if (!_nonce) {
    var $btnFallback = $('#wccm-preview-matches');
    if ($btnFallback.length) {
        var dataNonce = $btnFallback.data('nonce');
        if (dataNonce) _nonce = dataNonce;
    }
}

console.log('wccm ajax url:', _ajaxurl, 'action url:', _actionurl, 'nonce:', _nonce);

if(_ajaxurl){
 $.post(_ajaxurl,{action:'jtc_wccc_tree',_ajax_nonce:_nonce},function(res){
   if(res && res.success) render(res.data);
 });
}

// Preview matches button handler - use admin-post.php instead of admin-ajax.php
$('#wccm-preview-matches').on('click', function(){
  const $btn = $(this);
  const nonce = $btn.data('nonce') || _nonce || '';
  const threshold = parseFloat($('#wccm-threshold').val()) || 0.85;
  $btn.prop('disabled', true).text('Loading...');
  
  const formData = new FormData();
  formData.append('action', 'jtc_wccc_preview_matches');
  formData.append('_wpnonce', nonce);
  formData.append('threshold', threshold);
  
  console.log('POST to', _actionurl, 'with nonce:', nonce, 'threshold:', threshold);
  
  $.ajax({
    url: _actionurl,
    type: 'POST',
    data: formData,
    processData: false,
    contentType: false,
    success: function(res){
      $btn.prop('disabled', false).text('Preview matches');
      let data;
      try { data = typeof res === 'string' ? JSON.parse(res) : res; } catch(e) { data = null; }
      if(data && data.success){
        const d = data.data;
        const container = $('#wccm-preview-results').empty();
        container.append('<div>Found '+d.count+' suggestions (threshold '+d.threshold+')</div>');
        if(d.count>0){
          const table = $("<table class='widefat'><thead><tr><th>A</th><th>B</th><th>Score</th></tr></thead><tbody></tbody></table>");
          d.suggestions.forEach(s=>{
            const row = $('<tr>');
            row.append('<td>'+escapeHtml(s.a.name+' ('+s.a.term_id+')')+'</td>');
            row.append('<td>'+escapeHtml(s.b.name+' ('+s.b.term_id+')')+'</td>');
            row.append('<td>'+s.score+'</td>');
            table.find('tbody').append(row);
          });
          container.append(table);
        }
      } else {
        $('#wccm-preview-results').html('<div class="error">Error: '+(data && data.data ? JSON.stringify(data.data) : 'unknown')+'</div>');
      }
    },
    error: function(xhr, status, err){
      $btn.prop('disabled', false).text('Preview matches');
      $('#wccm-preview-results').html('<div class="error">Request failed: '+xhr.status+' - '+status+'<br/>' + xhr.responseText + '</div>');
      console.error('POST error', xhr, status, err);
    }
  });
});

// Test AJAX connectivity button 
$('#wccm-test-ajax').on('click', function(){
  const $btn = $(this);
  const nonce = $('#wccm-preview-matches').data('nonce') || _nonce || '';
  $btn.prop('disabled', true).text('Pinging...');
  
  const formData = new FormData();
  formData.append('action', 'jtc_wccc_ping');
  formData.append('_wpnonce', nonce);
  
  console.log('Ping to', _actionurl, 'with nonce:', nonce);
  
  $.ajax({
    url: _actionurl,
    type: 'POST',
    data: formData,
    processData: false,
    contentType: false,
    success: function(res){
      $btn.prop('disabled', false).text('Test AJAX');
      let data;
      try { data = typeof res === 'string' ? JSON.parse(res) : res; } catch(e) { data = res; }
      if(data && data.success){
        $('#wccm-preview-results').html('<pre>'+JSON.stringify(data.data,null,2)+'</pre>');
      } else {
        $('#wccm-preview-results').html('<div class="error">Ping failed: '+JSON.stringify(data)+'</div>');
      }
    },
    error: function(xhr){
      $btn.prop('disabled', false).text('Test AJAX');
      $('#wccm-preview-results').html('<div class="error">Ping request failed: '+xhr.status+'<br/>'+xhr.responseText+'</div>');
      console.error('Ping error', xhr);
    }
  });
});

$('#wccm-collapse').on('click',()=>$('#wccm-tree-root').hide());
$('#wccm-expand').on('click',()=>$('#wccm-tree-root').show());

});