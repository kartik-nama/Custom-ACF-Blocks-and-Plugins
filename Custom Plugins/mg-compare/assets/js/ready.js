var allConfigurations = JSON.parse(window.mortgages.allConfigurations);
var results = JSON.parse(window.mortgages.results);
var banks = JSON.parse(window.mortgages.banks);

jQuery(document).ready(function($){
  $('#mg-amount').focus(function(){
      $(this).val('');
  });

  var wrapper = $('.bs_mortgage_wrapper_results');

  function scroll_down(){
    if($(window).width() <= 768){
      var amount;
      if($(window).width() <= 409){
          amount = 75;
      } else if ($(window).width() <= 715){
          amount = 53;
      } else{
          amount = 30;
      }
      var gurl = new URL(window.location.href);
      var g_param = gurl.searchParams.get("amount");
      if(g_param){
          $('html, body').animate({
              scrollTop: $('.bs_mortgage_wrapper_results').offset().top-amount
          }, 'slow');
      }
    }
  }

  if(wrapper.length > 0){
    scroll_down();
    window.addEventListener('orientationchange', function(){
        scroll_down();
    });
  }

  function unique(array){
    return array.filter(function(el, index, arr) {
        return index == arr.indexOf(el);
    });
  }
      
  var adjustFomulas = function(){
    var duration = parseInt($('#mg-duration').val());
    var allowed_formulas = [];
    $(allConfigurations).each(function(i, el){
        if(parseInt(el.duration_start) <= duration && parseInt(el.duration_end) >= duration){
            allowed_formulas.push(el.formula);
        }
    });
    
    allowed_formulas = unique(allowed_formulas);
              
    $('#mg-formula option').each(function(i, opt){
      if(allowed_formulas.indexOf(opt.value) == -1){
          if(opt.value == $('#mg-formula').val()){
              $('#mg-formula').val('fixed');
          }
          $(opt).hide();
      }else{
          $(opt).show();
      }
    });
  };
  
  adjustFomulas();
  
  $('#mg-duration').change(function(){
    adjustFomulas();
  });

  //Sticky scroll
  var header = document.getElementById("sticky-block");
  if(header){
    window.onscroll = function() {addSticky()};        
    var sticky = header.offsetTop;
    function addSticky() {
      if (window.pageYOffset > sticky) {
          header.classList.add("sticky-filter-block");
      } else {
          header.classList.remove("sticky-filter-block");
      }
    }
  }
  var $window = $(window);

  $('.show_tabs').click(function(){
    $(this).parents('.bs_result').find('.bs__tabs_data_content').slideToggle(200).toggleClass('mortgage_tabs_active');

    $(this).text(function(i, text){
        return text === window.mortgages.i18n.more_info ? window.mortgages.i18n.less_info : window.mortgages.i18n.more_info;
    });
  });

  function formatEuro(x){
    x = x.split(',').join('').split('.').join('').split(' ').join('').split('€').join('');
    let i = parseInt(x = Math.abs(Number(x) || 0).toFixed(0)).toString();
    if(i.length > 0 && i != 0){
        let j = (i.length > 3) ? i.length % 3 : 0;
        x =  '€ ' + (j ? i.substr(0, j) + '.' : '') + i.substr(j).replace(/(\d{3})(?=\d)/g, "$1" + '.');
        return x;
    }
  }

  $('#mg-amount').blur(function(){
    if(getNumericAmount($(this).val()) == 0){
        $(this).val(170000);
    }
    $(this).val(formatEuro($(this).val()));
  }).keyup(function(){
    $(this).val(formatEuro($(this).val()));
  });

  $('#house-found-loan-amount').blur(function(){
    if(getNumericAmount($(this).val()) == 0){
        $(this).val(0);
    }
    $(this).val(formatEuro($(this).val()));
  }).keyup(function(){
    if(getNumericAmount($(this).val()) == 0){
        $(this).val(0);
    }
    $(this).val(formatEuro($(this).val()));
  });

  $('#house-found-loan-amount-to-offer').blur(function(){
    if(getNumericAmount($(this).val()) == 0){
        $(this).val(0);
    }
    $(this).val(formatEuro($(this).val()));
  }).keyup(function(){
    if(getNumericAmount($(this).val()) == 0){
        $(this).val(0);
    }
    $(this).val(formatEuro($(this).val()));
  });

  $('#house-found-loan-amount-offered').blur(function(){
    if(getNumericAmount($(this).val()) == 0){
        $(this).val(0);
    }
    $(this).val(formatEuro($(this).val()));
  }).keyup(function(){
    if(getNumericAmount($(this).val()) == 0){
        $(this).val(0);
    }
    $(this).val(formatEuro($(this).val()));
  });

  $('#house-found-loan-purchase-amount').blur(function(){
    if(getNumericAmount($(this).val()) == 0){
        $(this).val(0);
    }
    $(this).val(formatEuro($(this).val()));
  }).keyup(function(){
    if(getNumericAmount($(this).val()) == 0){
        $(this).val(0);
    }
    $(this).val(formatEuro($(this).val()));
  });

  $('#refinance-property-value').blur(function(){
    if(getNumericAmount($(this).val()) == 0){
        $(this).val(0);
    }
    $(this).val(formatEuro($(this).val()));
  }).keyup(function(){
    if(getNumericAmount($(this).val()) == 0){
        $(this).val(0);
    }
    $(this).val(formatEuro($(this).val()));
  });

  $('#refinance-remaining-debt').blur(function(){
    if(getNumericAmount($(this).val()) == 0){
        $(this).val(0);
    }
    $(this).val(formatEuro($(this).val()));
  }).keyup(function(){
    if(getNumericAmount($(this).val()) == 0){
        $(this).val(0);
    }
    $(this).val(formatEuro($(this).val()));
  });

  $('#amount-own-money').blur(function(){
    if(getNumericAmount($(this).val()) == 0){
        $(this).val(0);
    }
    $(this).val(formatEuro($(this).val()));
  }).keyup(function(){
    if(getNumericAmount($(this).val()) == 0){
        $(this).val(0);
    }
    $(this).val(formatEuro($(this).val()));
  });

  $('#amount-current-debt').blur(function(){
    if(getNumericAmount($(this).val()) == 0){
        $(this).val(0);
    }
    $(this).val(formatEuro($(this).val()));
  }).keyup(function(){
    if(getNumericAmount($(this).val()) == 0){
        $(this).val(0);
    }
    $(this).val(formatEuro($(this).val()));
  });

  $('#monthly-income').blur(function(){
    if(getNumericAmount($(this).val()) == 0){
        $(this).val(0);
    }
    $(this).val(formatEuro($(this).val()));
  }).keyup(function(){
    if(getNumericAmount($(this).val()) == 0){
        $(this).val(0);
    }
    $(this).val(formatEuro($(this).val()));
  });

  $('#extra-income').blur(function(){
      if(getNumericAmount($(this).val()) == 0){
          $(this).val(0);
      }
      $(this).val(formatEuro($(this).val()));
  }).keyup(function(){
      if(getNumericAmount($(this).val()) == 0){
          $(this).val(0);
      }
      $(this).val(formatEuro($(this).val()));
  });

  $('#amount-aliment').blur(function(){
      if(getNumericAmount($(this).val()) == 0){
          $(this).val(0);
      }
      $(this).val(formatEuro($(this).val()));
  }).keyup(function(){
      if(getNumericAmount($(this).val()) == 0){
          $(this).val(0);
      }
      $(this).val(formatEuro($(this).val()));
  });

  $('#partner-monthly-income').blur(function(){
      if(getNumericAmount($(this).val()) == 0){
          $(this).val(0);
      }
      $(this).val(formatEuro($(this).val()));
  }).keyup(function(){
      if(getNumericAmount($(this).val()) == 0){
          $(this).val(0);
      }
      $(this).val(formatEuro($(this).val()));
  });

  $('#partner-amount-extra-income').blur(function(){
      if(getNumericAmount($(this).val()) == 0){
          $(this).val(0);
      }
      $(this).val(formatEuro($(this).val()));
  }).keyup(function(){
      if(getNumericAmount($(this).val()) == 0){
          $(this).val(0);
      }
      $(this).val(formatEuro($(this).val()));
  });

  $('#partner-monthly-redeem').blur(function(){
      if(getNumericAmount($(this).val()) == 0){
          $(this).val(0);
      }
      $(this).val(formatEuro($(this).val()));
  }).keyup(function(){
      if(getNumericAmount($(this).val()) == 0){
          $(this).val(0);
      }
      $(this).val(formatEuro($(this).val()));
  });

  function getNumericAmount(x){
      x = x.split(',').join('').split('.').join('').split(' ').join('').split('€').join('');
      x = parseInt(x = Math.abs(Number(x) || 0).toFixed(0)).toString();
      return x;
  }

  if (window.mg_amount) {
    $('#mg-amount').blur();
  
    $([document.documentElement, document.body]).animate({
        scrollTop: $("#results").offset().top - 20
    }, 0);

  }

  $('#submit_mortgage_filter').click(function(){
      window.location.href = '?mg_filter&amount=' + getNumericAmount($('#mg-amount').val())+'&duration=' + $('#mg-duration option:selected').first().val()+'&formula=' + $('#mg-formula option:selected').first().val();
  });

  $('.bs_mortgage_result').sort(function(a, b){
      return $(a).attr('data-top-bank') > $(b).attr('data-top-bank') ? -1 : 1;
  }).appendTo('.bs_mortgage_results_inner');

  var ii = 0;
  $('.bs_mortgage_result').each(function(i, el){
      if(i > 7){
          $(el).hide();
          $('#more').show();
          ii++;
      }
  });

  $('#more').text($('#more').text().replace('{x}', ii));

  $('#more').click(function(){
      $('.bs_mortgage_result').show();
      $(this).hide();
  });

  $('.bs_sort_option').click(function(){
      $('.bs_sort_option').removeClass('sorted-asc').removeClass('sorted-desc');
      if($(this).attr('data-sort') == 'provider'){
          if($(this).attr('data-direction') == '' || $(this).attr('data-direction') == 'asc'){
              $('.bs_mortgage_result').sort(function(a, b){
                  return $(a).attr('data-name') > $(b).attr('data-name') ? -1 : 1;
              }).appendTo('.bs_mortgage_results_inner');
              $(this).attr('data-direction', 'desc');
              $(this).addClass('sorted-asc');
          }else{
              $('.bs_mortgage_result').sort(function(a, b){
                  return $(a).attr('data-name') > $(b).attr('data-name') ? 1 : -1;
              }).appendTo('.bs_mortgage_results_inner');
              $(this).attr('data-direction', 'asc');
              $(this).addClass('sorted-desc');
          }
      }
      if($(this).attr('data-sort') == 'interest'){
          if($(this).attr('data-direction') == '' || $(this).attr('data-direction') == 'asc'){
              $('.bs_mortgage_result').sort(function(a, b){
                  return $(a).attr('data-interest') > $(b).attr('data-interest') ? -1 : 1;
              }).appendTo('.bs_mortgage_results_inner');
              $(this).attr('data-direction', 'desc');
              $(this).addClass('sorted-desc');
          }else{
              $('.bs_mortgage_result').sort(function(a, b){
                  return $(a).attr('data-interest') > $(b).attr('data-interest') ? 1 : -1;
              }).appendTo('.bs_mortgage_results_inner');
              $(this).attr('data-direction', 'asc');
              $(this).addClass('sorted-asc');
          }
      }
      $('html,body').animate({
          scrollTop: 0},
      200);
  });
});