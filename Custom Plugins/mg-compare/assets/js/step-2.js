jQuery(document).ready(function($){
  $('.mortgage-situation-selection').on('click', function(){
      var $this = $(this);
      $this.parent().find('.mortgage-situation-selection--active').removeClass('mortgage-situation-selection--active');
      $this.addClass('mortgage-situation-selection--active');
      
      var attr = $this.attr('data-options');
      
      if(attr == 'search-house'){
          $('.search-house-options').show();
          $('.found-house-options').hide();
          $('.refinance-house-options').hide();
      } 

      if(attr == 'found-house'){
          $('.search-house-options').hide();
          $('.found-house-options').show();
          $('.refinance-house-options').hide();
      } 

      if(attr == 'refinance-house'){
          $('.search-house-options').hide();
          $('.found-house-options').hide();
          $('.refinance-house-options').show();
      }
      
      if($(window).height() <= 750 && $(window).width() <= 768){
          $('html, body').animate({
              scrollTop: $("#mortgage_scroll_to_options").offset().top
          }, 400);
      }
  });

  $('#house-found-interest-offered, #refinance-current-interest').blur(function(){
      var val = $(this).val();
      if($.trim(val) != ''){
          if(val.indexOf('%') == -1){
              $(this).val(val+'%');
          }
      }
  });

  $('.found-house-options input[type=radio]').click(function(){
      $('.option-fields').hide();
      $('.' + $(this).attr('data-show')).show();
  });
})