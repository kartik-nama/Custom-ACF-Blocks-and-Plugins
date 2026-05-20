jQuery(document).ready(function($){
  $('.mortgage_custom_select').on('click', function(){
      $(this).parent().find('.mortgage_custom_select--active').removeClass('mortgage_custom_select--active');
      $(this).addClass('mortgage_custom_select--active');
     
      if($(this).hasClass('mortgage_custom_select-yes')){
          $(this).parent().find('input').show(0);
      } else{
          $(this).parent().find('input').hide(0);
      }
  });

  $('.mortgage_about_partner_select').on('click', function(){
      $(this).parent().find('.mortgage_custom_select--active').removeClass('mortgage_custom_select--active');
      $(this).addClass('mortgage_custom_select--active');
     
      if($(this).hasClass('mortgage_custom_select-yes')){
          $('.mortgage_about_partner').show(0);
      } else{
          $('.mortgage_about_partner').hide(0);
      }
  }); 

})