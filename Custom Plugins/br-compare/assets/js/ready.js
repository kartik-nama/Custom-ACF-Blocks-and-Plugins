jQuery(document).ready(function($){
  $('.bs__more_info_btn').on('click', function(){
  // Toggle button text
  $(this).text(function(i, text){
      return text === window.brokers.i18n.more_info ? window.brokers.i18n.less_info : window.brokers.i18n.more_info;
  });

  // Add class to determine wich block is active (desktop and mobile view)
  $(this).parents('.bs_results_item').find('.bs__more_info_tabs').toggleClass('bs_active_tab_group');
  $(this).parents('.bs_results_item').find('.bs__mobile_info_tabs').toggleClass('bs_active_tab_group');

  if($(window).width() > 550){
      $(this).parents('.bs_results_item').find('.bs__more_info_tabs').toggle();
      $(this).parents('.bs_results_item').toggleClass('auto_height');
      $(this).parents('.bs_results_item').find('.bs__mobile_info_tabs').hide();
  } else{
      $(this).parents('.bs_results_item').find('.bs__mobile_info_tabs').toggle();
      $(this).parents('.bs_results_item').find('.bs__more_info_tabs').hide();
  }
});

var delay = null;
var timeout = 1200;
var provider_ids = JSON.parse(window.brokers.providers_query);

  $('.bs__result_sort_by').change(function () {
      clearTimeout(delay);
      delay = setTimeout(function() {loadResults(provider_ids); }, timeout);
  });

  $('.bs_filters input[type=checkbox]').change(function () {
      clearTimeout(delay);
      delay = setTimeout(function() {loadResults(provider_ids); }, timeout);
  });
  
  $('#show-more').click(function () {
      $('.bs_filter_checkbox').show();
      $(this).hide();
      $('#show-less').show();
  });

  $('#show-less').click(function () {
      $('.bs_filter_checkbox.initially-hidden').hide();
      $(this).hide();
      $('#show-more').show();
  });

  $('.provider-checkbox').change(function () {
      let id = parseInt($(this).attr('data-provider-id'));
      if ($(this).is(":checked")) {
          if (provider_ids.indexOf(id) === -1) {
              provider_ids.push(id);
          }
      } else {
          if (provider_ids.indexOf(id) !== -1) {
              provider_ids.splice(provider_ids.indexOf(id), 1);
          }
      }
      clearTimeout(delay);
      delay = setTimeout(function() { loadResults(provider_ids); }, timeout);
  });

  var provider_compare_ids = [];

  $('.compare-provider').change(function () {
      let id = $(this).attr('data-provider-id');
      let logo = $(this).attr('data-logo-url');
      let tc = $(this).attr('data-transaction-costs');
      if ($(this).is(':checked')) {
          add_provider_to_compare(id, logo, tc);
      } else {
          remove_provider_to_compare(id);
      }
      init_comparison_bar();
  });

  $('.compare-provider').each(function () { 
      let id = $(this).attr('data-provider-id');
      let logo = $(this).attr('data-logo-url');
      let tc = $(this).attr('data-transaction-costs');
      if ($(this).is(':checked')) {
          add_provider_to_compare(id, logo, tc);
      };
      init_comparison_bar();
  }); 

  function init_comparison_bar(){
      if (provider_compare_ids.length == 3) {
          $('.compare-provider').each(function () {
              if (!$(this).is(':checked')) {
                  $(this).attr('disabled', 'disabled');
                  $(this).parent().css('color', '#666');
              }
          });
      } else {
          $('.compare-provider').removeAttr('disabled');
          $('.compare-provider').parent().css('color', '#212121');
      }
      $('.bs_compare_selection').html('');

      $(provider_compare_ids).each(function (i, x) {
          add_to_comparison(x.logo_url, x.tc, x.id);
      });

      for (var i = 0; i < (3 - provider_compare_ids.length); i++) {
          add_empty_to_comparison();
      }
      if(provider_compare_ids.length == 1){
          $('.bs_compare_selection').append('<span class="bs_compare_error">Kies nog een product om te kunnen vergelijken</span>'); //FIXME
      } else{
          $('.bs_compare_selection').append('<button type="button" style="border: none;" class="bs_compare_button">Vergelijken</button>'); // FIXME
      }
  }

  function add_provider_to_compare(id, logo_url, tc) {
      $('.bs_wrapper_compare_selection').show();
      if (provider_compare_ids.length < 3) {
          provider_compare_ids.push({
              id: id,
              logo_url: logo_url,
              tc: tc
          });
      }
  }

  function remove_provider_to_compare(id) {
      provider_compare_ids = provider_compare_ids.filter(function(x){
          return x.id !== id;
      });
      if(provider_compare_ids.length == 0){
          $('.bs_wrapper_compare_selection').hide();
      }
  }

  function add_to_comparison(logo_url, tc, id) {
      let placeholder = $('#placeholder').html().replace('{logo_src}', logo_url).replace('{tc_src}', tc).replace('{provider_id}', id);
      $('.bs_compare_selection').append(placeholder);
  }

  function add_empty_to_comparison() {
      $('.bs_compare_selection').append($('#placeholder_empty').html());
  }

  $(document).on('click', '.bs_compare_button', function(){
      let params = getSearchParameters();
      params.compare = provider_compare_ids.map(function(x){ return x.id});
      window.location.href = '?' + searchParametersToQueryString(params)
  });

  $(document).on('click', '.bs_compare_remove', function(){
      let provider_id = $(this).attr('data-provider-id');
      remove_provider_to_compare(provider_id);
      init_comparison_bar();

      $('.compare-provider[data-provider-id="'+provider_id+'"]').prop('checked', false);
  });

});