function checkTarget(e, url){
  e = e || window.event;
  var target = e.target || e.srcElement;
  if( url != ''){
      if(target.tagName != 'IMG'){
          window.open( url );
      }
  }
}

function loadResults(provider_ids) {
  $('.bs_results_item').hide();
  $('.bs_results').append('<div class="bs_results_item loading_container"><img class="load_animation" src="' + window.brokers.plugin_dir_url + '/assets/img/ball_animation.svg"/><p class="loading">We maken een nieuwe vergelijking voor je</p></div>'); // FIXME $plugin_url_dir  && 'We maken een nieuwe vergelijking voor je', 'bankshopper');

  var root = location.protocol + '//' + location.host + location.pathname;
  var params = getSearchParameters();
  
  $.each($('.bs_filters input[type=checkbox]'), function(i, e){
      if($(e).is(':checked')){
          params[$(e).attr('data-filter')] = 1;
      }else{
          delete params[$(e).attr('data-filter')];
      }
  });
  
  if (provider_ids.length > 0) {
      params.providers = provider_ids.join(',');
  } else {
      delete params.providers;
  }
  window.location.href = root + '?' + searchParametersToQueryString(params);
}

function getSearchParameters() {
  var prmstr = window.location.search.substr(1);
  return prmstr != null && prmstr != "" ? transformToAssocArray(prmstr) : {};
}

function transformToAssocArray( prmstr ) {
  var params = {};
  var prmarr = prmstr.split("&");
  for ( var i = 0; i < prmarr.length; i++) {
      var tmparr = prmarr[i].split("=");
      params[tmparr[0]] = tmparr[1];
  }
  return params;
}

function searchParametersToQueryString(params){
  var keyval = [];
  for(x in params){
      keyval.push(x + '=' + params[x]);
  }
  return keyval.join('&');
}
      
function to_number(x){
  x = x + '';
  x = x.split('€').join('').split('&euro;').join('').split('.').join('').split(',').join('').split('-').join('').split(' ').join('');
  return parseInt(x);
}

function to_euro(x){
  x = x.toLocaleString('nl-NL', {style: 'currency', currency: 'EUR'}).split(',')[0];
  return x;
}