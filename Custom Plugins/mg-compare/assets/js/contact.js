jQuery(document).ready(function($) {

  $('#br_form_email').blur(function(){
      if (!validateEmail($('#br_form_email').val())) {
          $('#br_form_email').parent().find('.not-valid-msg').show();
          $('#br_form_email').removeClass('valid-input');
          $('#br_form_email').addClass('not-valid');
      } else {
          $('#br_form_email').parent().find('.not-valid-msg').hide();
          $('#br_form_email').removeClass('not-valid');
          $('#br_form_email').addClass('valid-input');
      }
  });

  $('#br_form_lname').blur(function() {
      if ($('#br_form_lname').val().trim() == '') {
          $('#br_form_lname').parent().find('.not-valid-msg').show();
          $('#br_form_lname').removeClass('valid-input');
          $('#br_form_lname').addClass('not-valid');
      } else {
          $('#br_form_lname').parent().find('.not-valid-msg').hide();
          $('#br_form_lname').removeClass('not-valid');
          $('#br_form_lname').addClass('valid-input');
      }
  });

  $('#br_form_fname').blur(function() {
      if ($('#br_form_fname').val().trim() == '') {
          $('#br_form_fname').parent().find('.not-valid-msg').show();
          $('#br_form_fname').removeClass('valid-input');
          $('#br_form_fname').addClass('not-valid');
      } else {
          $('#br_form_fname').parent().find('.not-valid-msg').hide();
          $('#br_form_fname').removeClass('not-valid');
          $('#br_form_fname').addClass('valid-input');
      }
  });

  $('#br_form_city').blur(function() {
      if ($('#br_form_city').val().trim() == '') {
          $('#br_form_city').parent().find('.not-valid-msg').show();
          $('#br_form_city').removeClass('valid-input');
          $('#br_form_city').addClass('not-valid');
      }else{
          $('#br_form_city').parent().find('.not-valid-msg').hide();
          $('#br_form_city').removeClass('not-valid');
          $('#br_form_city').addClass('valid-input');
      }
  });
  
  $('#br_form_street').blur(function() {
      if ($('#br_form_street').val().trim() == '') {
          $('#br_form_street').parent().find('.not-valid-msg').show();
          $('#br_form_street').removeClass('valid-input');
          $('#br_form_street').addClass('not-valid');
      }else{
          $('#br_form_street').parent().find('.not-valid-msg').hide();
          $('#br_form_street').removeClass('not-valid');
          $('#br_form_street').addClass('valid-input');
      }
  });
  
  $('#br_form_housenumber').blur(function() {
      if ($('#br_form_housenumber').val().trim() == '') {
          $('#br_form_housenumber').parent().find('.not-valid-msg').show();
          $('#br_form_housenumber').removeClass('valid-input');
          $('#br_form_housenumber').addClass('not-valid');
      }else{
          $('#br_form_housenumber').parent().find('.not-valid-msg').hide();
          $('#br_form_housenumber').removeClass('not-valid');
          $('#br_form_housenumber').addClass('valid-input');
      }
  }); 

  $('#br_form_zipcode').blur(function() {
      if (isNaN(parseInt($('#br_form_zipcode').val().trim())) || parseInt($('#br_form_zipcode').val().trim()) < 1000 || parseInt($('#br_form_zipcode').val().trim()) > 9999 || parseInt($('#br_form_zipcode').val().trim()).toString() != $('#br_form_zipcode').val().trim().toString()) {
          $('#br_form_zipcode').parent().find('.not-valid-msg').show();
          $('#br_form_zipcode').removeClass('valid-input');
          $('#br_form_zipcode').addClass('not-valid');
      } else {
          $('#br_form_zipcode').val(parseInt($('#br_form_zipcode').val().trim()));
          $('#br_form_zipcode').parent().find('.not-valid-msg').hide();
          $('#br_form_zipcode').removeClass('not-valid');
          $('#br_form_zipcode').addClass('valid-input');
      }
  });

  $('#br_form_phone').on('blur change', function() {
      var pattern = /^[+]*[(]{0,1}[0-9]{1,3}[)]{0,1}[-\s\./0-9]*$/g;
      if ($('#br_form_phone').val().trim() == '' || !pattern.test($('#br_form_phone').val())) {
          $('#br_form_phone').parent().find('.not-valid-msg').show();
          $('#br_form_phone').removeClass('valid-input');
          $('#br_form_phone').addClass('not-valid');
      } else {
          $('#br_form_phone').parent().find('.not-valid-msg').hide();
          $('#br_form_phone').removeClass('not-valid');
          $('#br_form_phone').addClass('valid-input');
      }
  });

  $('#house-found-loan-amount-to-offer').blur(function() {
      if ($('#house-found-loan-amount-to-offer').val().trim() == '' || getNumericAmount($('#house-found-loan-amount-to-offer').val().trim()) == 0) {
          $('#house-found-loan-amount-to-offer').removeClass('valid-input');
          $('#house-found-loan-amount-to-offer').addClass('not-valid');
          $('#house-found-loan-amount-to-offer').parent().find('.not-valid-msg').show();
      } else {
          $('#house-found-loan-amount-to-offer').removeClass('not-valid');
          $('#house-found-loan-amount-to-offer').addClass('valid-input');
          $('#house-found-loan-amount-to-offer').parent().find('.not-valid-msg').hide();
      }
  });

  $('#house-found-loan-amount-offered').blur(function() {
      if ($('#house-found-loan-amount-offered').val().trim() == '' || getNumericAmount($('#house-found-loan-amount-offered').val().trim()) == 0) {
          $('#house-found-loan-amount-offered').removeClass('valid-input');
          $('#house-found-loan-amount-offered').addClass('not-valid');
          $('#house-found-loan-amount-offered').parent().find('.not-valid-msg').show();
      } else {
          $('#house-found-loan-amount-offered').removeClass('not-valid');
          $('#house-found-loan-amount-offered').addClass('valid-input');
          $('#house-found-loan-amount-offered').parent().find('.not-valid-msg').hide();
      }
  });

  $('#house-found-loan-amount').blur(function() {
      if ($('#house-found-loan-amount').val().trim() == '' || getNumericAmount($('#house-found-loan-amount').val().trim()) == 0) {
          $('#house-found-loan-amount').removeClass('valid-input');
          $('#house-found-loan-amount').addClass('not-valid');
          $('#house-found-loan-amount').parent().find('.not-valid-msg').show();
      } else {
          $('#house-found-loan-amount').removeClass('not-valid');
          $('#house-found-loan-amount').addClass('valid-input');
          $('#house-found-loan-amount').parent().find('.not-valid-msg').hide();
      }
  });

  $('#house-found-interest-offered').blur(function() {
      if ($('#house-found-interest-offered').val().trim() == '' || getNumericAmount($('#house-found-interest-offered').val().trim()) == 0) {
          $('#house-found-interest-offered').removeClass('valid-input');
          $('#house-found-interest-offered').addClass('not-valid');
          $('#house-found-interest-offered').parent().find('.not-valid-msg').show();
      } else {
          $('#house-found-interest-offered').removeClass('not-valid');
          $('#house-found-interest-offered').addClass('valid-input');
          $('#house-found-interest-offered').parent().find('.not-valid-msg').hide();
      }
  });

  $('#house-found-formula-offered').blur(function() {
      if ($('#house-found-formula-offered').val() == '-1') {
          $('#house-found-formula-offered').removeClass('valid-input');
          $('#house-found-formula-offered').addClass('not-valid');
          $('#house-found-formula-offered').parent().find('.not-valid-msg').show();
      } else {
          $('#house-found-formula-offered').removeClass('not-valid');
          $('#house-found-formula-offered').addClass('valid-input');
          $('#house-found-formula-offered').parent().find('.not-valid-msg').hide();
      }
  });

  $('#house-found-duration-offered').blur(function() {
      if ($('#house-found-duration-offered').val() == '-1') {
          $('#house-found-duration-offered').removeClass('valid-input');
          $('#house-found-duration-offered').addClass('not-valid');
          $('#house-found-duration-offered').parent().find('.not-valid-msg').show();
      } else {
          $('#house-found-duration-offered').removeClass('not-valid');
          $('#house-found-duration-offered').addClass('valid-input');
          $('#house-found-duration-offered').parent().find('.not-valid-msg').hide();
      }
  });


  $('#house-found-loan-purchase-amount').blur(function() {
      if ($('#house-found-loan-purchase-amount').val().trim() == '' || getNumericAmount($('#house-found-loan-purchase-amount').val().trim()) == 0) {
          $('#house-found-loan-purchase-amount').removeClass('valid-input');
          $('#house-found-loan-purchase-amount').addClass('not-valid');
          $('#house-found-loan-purchase-amount').parent().find('.not-valid-msg').show();
      } else {
          $('#house-found-loan-purchase-amount').removeClass('not-valid');
          $('#house-found-loan-purchase-amount').addClass('valid-input');
          $('#house-found-loan-purchase-amount').parent().find('.not-valid-msg').hide();
      }
  });

  $('#refinance-property-value').blur(function() {
      if ($('#refinance-property-value').val().trim() == '' || getNumericAmount($('#refinance-property-value').val().trim()) == 0) {
          $('#refinance-property-value').removeClass('valid-input');
          $('#refinance-property-value').addClass('not-valid');
          $('#refinance-property-value').parent().find('.not-valid-msg').show();
      } else {
          $('#refinance-property-value').removeClass('not-valid');
          $('#refinance-property-value').addClass('valid-input');
          $('#refinance-property-value').parent().find('.not-valid-msg').hide();
      }
  });

  $('#refinance-remaining-debt').blur(function() {
      if ($('#refinance-remaining-debt').val().trim() == '' || getNumericAmount($('#refinance-remaining-debt').val().trim()) == 0) {
          $('#refinance-remaining-debt').removeClass('valid-input');
          $('#refinance-remaining-debt').addClass('not-valid');
          $('#refinance-remaining-debt').parent().find('.not-valid-msg').show();
      } else {
          $('#refinance-remaining-debt').removeClass('not-valid');
          $('#refinance-remaining-debt').addClass('valid-input');
          $('#refinance-remaining-debt').parent().find('.not-valid-msg').hide();
      }
  });

  $('#refinance-current-interest').blur(function() {
      if ($('#refinance-current-interest').val().trim() == '' || getNumericAmount($('#refinance-current-interest').val().trim()) == 0) {
          $('#refinance-current-interest').removeClass('valid-input');
          $('#refinance-current-interest').addClass('not-valid');
          $('#refinance-current-interest').parent().find('.not-valid-msg').show();
      } else {
          $('#refinance-current-interest').removeClass('not-valid');
          $('#refinance-current-interest').addClass('valid-input');
          $('#refinance-current-interest').parent().find('.not-valid-msg').hide();
      }
  });

  $('#home-bank').blur(function() {
      if ($('#home-bank').val() == '-1') {
          $('#home-bank').removeClass('valid-input');
          $('#home-bank').addClass('not-valid');
          $('#home-bank').parent().find('.not-valid-msg').show();
      } else {
          $('#home-bank').removeClass('not-valid');
          $('#home-bank').addClass('valid-input');
          $('#home-bank').parent().find('.not-valid-msg').hide();
      }
  });

  $('#amount-own-money').blur(function() {
      if ($('#amount-own-money').val().trim() == '') {
          $('#amount-own-money').removeClass('valid-input');
          $('#amount-own-money').addClass('not-valid');
          $('#amount-own-money').parent().find('.not-valid-msg').show();
      } else {
          $('#amount-own-money').removeClass('not-valid');
          $('#amount-own-money').addClass('valid-input');
          $('#amount-own-money').parent().find('.not-valid-msg').hide();
      }
  });

  $('#amount-current-debt').blur(function() {
      if ($('#amount-current-debt').val().trim() == '' || getNumericAmount($('#amount-current-debt').val().trim()) == 0) {
          $('#amount-current-debt').removeClass('valid-input');
          $('#amount-current-debt').addClass('not-valid');
          $('#amount-current-debt').parent().find('.not-valid-msg').last().show();
      } else {
          $('#amount-current-debt').removeClass('not-valid');
          $('#amount-current-debt').addClass('valid-input');
          $('#amount-current-debt').parent().find('.not-valid-msg').last().hide();
      }
  });

  $('#monthly-income').blur(function() {
      if ($('#monthly-income').val().trim() == '') {
          $('#monthly-income').removeClass('valid-input');
          $('#monthly-income').addClass('not-valid');
          $('#monthly-income').parent().find('.not-valid-msg').show();
      } else {
          $('#monthly-income').removeClass('not-valid');
          $('#monthly-income').addClass('valid-input');
          $('#monthly-income').parent().find('.not-valid-msg').hide();
      }
  });

  $('#extra-income').blur(function() {
      if ($('#extra-income').val().trim() == '' || getNumericAmount($('#extra-income').val().trim()) == 0) {
          $('#extra-income').removeClass('valid-input');
          $('#extra-income').addClass('not-valid');
          $('#extra-income').parent().find('.not-valid-msg').last().show();
      } else {
          $('#extra-income').removeClass('not-valid');
          $('#extra-income').addClass('valid-input');
          $('#extra-income').parent().find('.not-valid-msg').last().hide();
      }
  });

  $('#amount-aliment').blur(function() {
      if ($('#amount-aliment').val().trim() == '' || getNumericAmount($('#amount-aliment').val().trim()) == 0) {
          $('#amount-aliment').removeClass('valid-input');
          $('#amount-aliment').addClass('not-valid');
          $('#amount-aliment').parent().find('.not-valid-msg').last().show();
      } else {
          $('#amount-aliment').removeClass('not-valid');
          $('#amount-aliment').addClass('valid-input');
          $('#amount-aliment').parent().find('.not-valid-msg').last().hide();
      }
  });

  $('#partner-monthly-income').blur(function() {
      if ($('#partner-monthly-income').val().trim() == '') {
          $('#partner-monthly-income').removeClass('valid-input');
          $('#partner-monthly-income').addClass('not-valid');
          $('#partner-monthly-income').parent().find('.not-valid-msg').show();
      } else {
          $('#partner-monthly-income').removeClass('not-valid');
          $('#partner-monthly-income').addClass('valid-input');
          $('#partner-monthly-income').parent().find('.not-valid-msg').hide();
      }
  });

  $('#partner-amount-extra-income').blur(function() {
      if ($('#partner-amount-extra-income').val().trim() == '' || getNumericAmount($('#partner-amount-extra-income').val().trim()) == 0) {
          $('#partner-amount-extra-income').removeClass('valid-input');
          $('#partner-amount-extra-income').addClass('not-valid');
          $('#partner-amount-extra-income').parent().find('.not-valid-msg').last().show();
      } else {
          $('#partner-amount-extra-income').removeClass('not-valid');
          $('#partner-amount-extra-income').addClass('valid-input');
          $('#partner-amount-extra-income').parent().find('.not-valid-msg').last().hide();
      }
  });

  $('#partner-monthly-redeem').blur(function() {
      if ($('#partner-monthly-redeem').val().trim() == '' || getNumericAmount($('#partner-monthly-redeem').val().trim()) == 0) {
          is_valid = false;
          $('#partner-monthly-redeem').removeClass('valid-input');
          $('#partner-monthly-redeem').addClass('not-valid');
          $('#partner-monthly-redeem').parent().find('.not-valid-msg').last().show();
      } else {
          $('#partner-monthly-redeem').removeClass('not-valid');
          $('#partner-monthly-redeem').addClass('valid-input');
          $('#partner-monthly-redeem').parent().find('.not-valid-msg').last().hide();
      }
  });

  function loadProgress(){
      if (localStorage.getItem("data") !== null) {
          var data = JSON.parse(localStorage.getItem("data"));
          data.step1.salutation == 1 ? $('#male_radio').click() : $('#female_radio').click();
          $('#br_form_fname').val(data.step1.first_name);
          $('#br_form_lname').val(data.step1.last_name);
          $('#br_form_email').val(data.step1.email);
          $('#br_form_zipcode').val(data.step1.zipcode);
          $('#br_form_city').val(data.step1.city);
          $('#br_form_street').val(data.step1.street);
          $('#br_form_housenumber').val(data.step1.house_number);
          $('#br_form_phone').val(data.step1.phone);
          
          if(data.step2.situation && data.step2.situation != ''){
              $('#' + data.step2.situation).click();
          }
          
          if(data.step2.search_house_maximum_loan){
              $('.search-house-options input[type=radio]:eq(0)').click();
          }
                              
          if(data.step2.search_house_best_mg_fit){
              $('.search-house-options input[type=radio]:eq(1)').click();
          }
                              
          if(data.step2.search_house_both_questions){
              $('.search-house-options input[type=radio]:eq(2)').click();
          }
          
          /////
                         
          if(data.step2.house_found_bidding){
              $('.found-house-options input[type=radio]:eq(0)').click();
          }
                         
          if(data.step2.house_found_bidding_accepted){
              $('.found-house-options input[type=radio]:eq(1)').click();
          }
                         
          if(data.step2.house_found_better_interest){
              $('.found-house-options input[type=radio]:eq(2)').click();
          }
                         
          if(data.step2.house_found_finance_problems){
              $('.found-house-options input[type=radio]:eq(3)').click();
          }
          
          $('#house-found-loan-amount-to-offer').val(data.step2.house_found_bidding_offer);
          $('#house-found-loan-amount-offered').val(data.step2.house_found_bidding_accepted_offered);
          $('#house-found-loan-amount').val(data.step2.house_found_better_interest_amount);
          $('#house-found-interest-offered').val(data.step2.house_found_better_interest_rate_offered);
          $('#house-found-formula-offered').val(data.step2.house_found_better_interest_formula);
          $('#house-found-duration-offered').val(data.step2.house_found_better_interest_duration);
          
          /////
          
          $('#house-found-loan-purchase-amount').val(data.step2.house_found_finance_problems_purchase_price);
          
          //  ---- step3
          
          $('#home-bank').val(data.step3.home_bank);
          $('#amount-own-money').val(data.step3.own_deposit);
          if(data.step3.has_current_debt){
              $('.has-current-debt').first().click();
          }
          if(data.step3.buy_with_partner){
              $('.has-partner').first().click();
          }
          
          $('#amount-current-debt').val(data.step3.current_monthly_redeem);
          
          if(data.step3.buyer_income_employee){
              $('#about-you-radio1').click();
          }
          
          if(data.step3.buyer_income_type_self_employed){
              $('#about-you-radio2').click();
          }
          
          if(data.step3.buyer_income_type_other){
              $('#about-you-radio3').click();
          }
          
          if(data.step3.buyer_income_type_none){
              $('#about-you-radio4').click();
          }
          
          $('#monthly-income').val(data.step3.buyer_monthly_income);
          
          if(data.step3.buyer_has_other_monthly_income){
              $('.has-extra-income').first().click();
          }
          
          $('#extra-income').val(data.step3.buyer_amount_other_monthly_income);
          
          if(data.step3.buyer_pays_alimentation){
              $('.pay-aliment').first().click();
          }
          
          $('#amount-aliment').val(data.step3.buyer_amount_monthly_alimentation);
          
          $('#partner-monthly-income').val(data.step3.partner_monthly_income);
          
          if(data.step3.partner_has_other_monthly_income){
              $('.partner-has-extra-income').first().click();
          }
          
          $('#partner-amount-extra-income').val(data.step3.partner_amount_other_monthly_income);
          
          if(data.step3.partner_has_debt){
              $('.partner-has-debt').first().click();
          }
          
          $('#partner-monthly-redeem').val(data.step3.partner_current_monthly_redeem);
          
      }
  }
  
  loadProgress();

  $('.mortgage_next_step1').click(function () {
      storeProgress();
      var valid = function () {
          var is_valid = true;
          var i = 0;
          $('.mortgage_salutation input[type=radio]').each(function () {
              if ($(this).is(':checked')) {
                  i++;
              }
          });

          if (!i) {
              is_valid = false;
              $('.mortgage_salutation .not-valid-msg').show();
          }else{
              $('.mortgage_salutation .not-valid-msg').hide();
          }

          if (!validateEmail($('#br_form_email').val())) {
              is_valid = false;
              $('#br_form_email').parent().find('.not-valid-msg').show();
              $('#br_form_email').removeClass('valid-input');
              $('#br_form_email').addClass('not-valid');
          } else {
              $('#br_form_email').parent().find('.not-valid-msg').hide();
              $('#br_form_email').removeClass('not-valid');
              $('#br_form_email').addClass('valid-input');
          }

          if ($('#br_form_lname').val().trim() == '') {
              is_valid = false;
              $('#br_form_lname').parent().find('.not-valid-msg').show();
              $('#br_form_lname').removeClass('valid-input');
              $('#br_form_lname').addClass('not-valid');
          } else {
              $('#br_form_lname').parent().find('.not-valid-msg').hide();
              $('#br_form_lname').removeClass('not-valid');
              $('#br_form_lname').addClass('valid-input');
          }

          if ($('#br_form_fname').val().trim() == '') {
              is_valid = false;
              $('#br_form_fname').parent().find('.not-valid-msg').show();
              $('#br_form_fname').removeClass('valid-input');
              $('#br_form_fname').addClass('not-valid');
          } else {
              $('#br_form_fname').parent().find('.not-valid-msg').hide();
              $('#br_form_fname').removeClass('not-valid');
              $('#br_form_fname').addClass('valid-input');
          }

          if ($('#br_form_city').val().trim() == '') {
              is_valid = false;
              $('#br_form_city').parent().find('.not-valid-msg').show();
              $('#br_form_city').removeClass('valid-input');
              $('#br_form_city').addClass('not-valid');
          }else{
              $('#br_form_city').parent().find('.not-valid-msg').hide();
              $('#br_form_city').removeClass('not-valid');
              $('#br_form_city').addClass('valid-input');
          }
          
          if ($('#br_form_street').val().trim() == '') {
              is_valid = false;
              $('#br_form_street').parent().find('.not-valid-msg').show();
              $('#br_form_street').removeClass('valid-input');
              $('#br_form_street').addClass('not-valid');
          }else{
              $('#br_form_street').parent().find('.not-valid-msg').hide();
              $('#br_form_street').removeClass('not-valid');
              $('#br_form_street').addClass('valid-input');
          }
      
          if ($('#br_form_housenumber').val().trim() == '') {
              is_valid = false;
              $('#br_form_housenumber').parent().find('.not-valid-msg').show();
              $('#br_form_housenumber').removeClass('valid-input');
              $('#br_form_housenumber').addClass('not-valid');
          }else{
              $('#br_form_housenumber').parent().find('.not-valid-msg').hide();
              $('#br_form_housenumber').removeClass('not-valid');
              $('#br_form_housenumber').addClass('valid-input');
          }

          if (isNaN(parseInt($('#br_form_zipcode').val().trim())) || parseInt($('#br_form_zipcode').val().trim()) < 1000 || parseInt($('#br_form_zipcode').val().trim()) > 9999 || parseInt($('#br_form_zipcode').val().trim()).toString() != $('#br_form_zipcode').val().trim().toString()) {
              is_valid = false;
              $('#br_form_zipcode').parent().find('.not-valid-msg').show();
              $('#br_form_zipcode').removeClass('valid-input');
              $('#br_form_zipcode').addClass('not-valid');
          } else {
              $('#br_form_zipcode').val(parseInt($('#br_form_zipcode').val().trim()));
              $('#br_form_zipcode').parent().find('.not-valid-msg').hide();
              $('#br_form_zipcode').removeClass('not-valid');
              $('#br_form_zipcode').addClass('valid-input');
          }
          
          var pattern = /^[+]*[(]{0,1}[0-9]{1,3}[)]{0,1}[-\s\./0-9]*$/g;
          if ($('#br_form_phone').val().trim() == '' || !pattern.test($('#br_form_phone').val())) {
              is_valid = false;
              $('#br_form_phone').parent().find('.not-valid-msg').show();
              $('#br_form_phone').removeClass('valid-input');
              $('#br_form_phone').addClass('not-valid');
          } else {
              $('#br_form_phone').parent().find('.not-valid-msg').hide();
              $('#br_form_phone').removeClass('not-valid');
              $('#br_form_phone').addClass('valid-input');
          }

          return is_valid;
      }();

      if (valid) {
          gotoStep(2);
          //$('#search-house').click();
      }
  });
  
  function storeProgress(){
      localStorage.setItem('data', JSON.stringify(collectAllData()));
  }

  $('.mortgage_previous_step1').click(function(){
      storeProgress();
      gotoStep(1);
  });

  $('.mortgage_previous_step2').click(function(){
      storeProgress();
      gotoStep(2);
  });

  $('.mortgage_next_step2').click(function () {
      storeProgress();
      
      if($('.mortgage-situation-selection--active').length == 0) {
          $('.mortgage-situation-selector-make-a-choice').show();
          return;
      }else{
          $('.mortgage-situation-selector-make-a-choice').hide();
      }
  
      var valid = function () {
          var is_valid = true;
          
          if ($('.mortgage-situation-selection--active').attr('data-options') == 'search-house') {
              if($('.search-house-options input[type=radio]:checked').length == 0){
                  $('.search-house-options .make-a-choice').show();
                  is_valid = false;
              }else{
                  $('.search-house-options .make-a-choice').hide();
              }
          }

          if ($('.mortgage-situation-selection--active').attr('data-options') == 'found-house') {
              if($('.found-house-options input[type=radio]:checked').length == 0){
                  $('.found-house-options .make-a-choice').show();
                  is_valid = false;
              }else{
                  $('.found-house-options .make-a-choice').hide();
              }
          
              if($('#found-radio1').is(':checked')) {
                  if ($('#house-found-loan-amount-to-offer').val().trim() == '' || getNumericAmount($('#house-found-loan-amount-to-offer').val().trim()) == 0) {
                      is_valid = false;
                      $('#house-found-loan-amount-to-offer').removeClass('valid-input');
                      $('#house-found-loan-amount-to-offer').addClass('not-valid');
                      $('#house-found-loan-amount-to-offer').parent().find('.not-valid-msg').show();
                  } else {
                      $('#house-found-loan-amount-to-offer').removeClass('not-valid');
                      $('#house-found-loan-amount-to-offer').addClass('valid-input');
                      $('#house-found-loan-amount-to-offer').parent().find('.not-valid-msg').hide();
                  }
              }
              if($('#found-radio2').is(':checked')) {
                  if ($('#house-found-loan-amount-offered').val().trim() == '' || getNumericAmount($('#house-found-loan-amount-offered').val().trim()) == 0) {
                      is_valid = false;
                      $('#house-found-loan-amount-offered').removeClass('valid-input');
                      $('#house-found-loan-amount-offered').addClass('not-valid');
                      $('#house-found-loan-amount-offered').parent().find('.not-valid-msg').show();
                  } else {
                      $('#house-found-loan-amount-offered').removeClass('not-valid');
                      $('#house-found-loan-amount-offered').addClass('valid-input');
                      $('#house-found-loan-amount-offered').parent().find('.not-valid-msg').hide();
                  }
              }
              if($('#found-radio3').is(':checked')) {
                  if ($('#house-found-loan-amount').val().trim() == '' || getNumericAmount($('#house-found-loan-amount').val().trim()) == 0) {
                      is_valid = false;
                      $('#house-found-loan-amount').removeClass('valid-input');
                      $('#house-found-loan-amount').addClass('not-valid');
                      $('#house-found-loan-amount').parent().find('.not-valid-msg').show();
                  } else {
                      $('#house-found-loan-amount').removeClass('not-valid');
                      $('#house-found-loan-amount').addClass('valid-input');
                      $('#house-found-loan-amount').parent().find('.not-valid-msg').hide();
                  }

                  if ($('#house-found-interest-offered').val().trim() == '' || getNumericAmount($('#house-found-interest-offered').val().trim()) == 0) {
                      is_valid = false;
                      $('#house-found-interest-offered').removeClass('valid-input');
                      $('#house-found-interest-offered').addClass('not-valid');
                      $('#house-found-interest-offered').parent().find('.not-valid-msg').show();
                  } else {
                      $('#house-found-interest-offered').removeClass('not-valid');
                      $('#house-found-interest-offered').addClass('valid-input');
                      $('#house-found-interest-offered').parent().find('.not-valid-msg').hide();
                  }

                  if ($('#house-found-formula-offered').val() == '-1') {
                      is_valid = false;
                      $('#house-found-formula-offered').removeClass('valid-input');
                      $('#house-found-formula-offered').addClass('not-valid');
                      $('#house-found-formula-offered').parent().find('.not-valid-msg').show();
                  } else {
                      $('#house-found-formula-offered').removeClass('not-valid');
                      $('#house-found-formula-offered').addClass('valid-input');
                      $('#house-found-formula-offered').parent().find('.not-valid-msg').hide();
                  }

                  if ($('#house-found-duration-offered').val() == '-1') {
                      is_valid = false;
                      $('#house-found-duration-offered').removeClass('valid-input');
                      $('#house-found-duration-offered').addClass('not-valid');
                      $('#house-found-duration-offered').parent().find('.not-valid-msg').show();
                  } else {
                      $('#house-found-duration-offered').removeClass('not-valid');
                      $('#house-found-duration-offered').addClass('valid-input');
                      $('#house-found-duration-offered').parent().find('.not-valid-msg').hide();
                  }
              }

              if($('#found-radio4').is(':checked')) {
                  if ($('#house-found-loan-purchase-amount').val().trim() == '' || getNumericAmount($('#house-found-loan-purchase-amount').val().trim()) == 0) {
                      is_valid = false;
                      $('#house-found-loan-purchase-amount').removeClass('valid-input');
                      $('#house-found-loan-purchase-amount').addClass('not-valid');
                      $('#house-found-loan-purchase-amount').parent().find('.not-valid-msg').show();
                  } else {
                      $('#house-found-loan-purchase-amount').removeClass('not-valid');
                      $('#house-found-loan-purchase-amount').addClass('valid-input');
                      $('#house-found-loan-purchase-amount').parent().find('.not-valid-msg').hide();
                  }
              }
          }
          if ($('.mortgage-situation-selection--active').attr('data-options') == 'refinance-house') {
              if ($('#refinance-property-value').val().trim() == '' || getNumericAmount($('#refinance-property-value').val().trim()) == 0) {
                  is_valid = false;
                  $('#refinance-property-value').removeClass('valid-input');
                  $('#refinance-property-value').addClass('not-valid');
                  $('#refinance-property-value').parent().find('.not-valid-msg').show();
              } else {
                  $('#refinance-property-value').removeClass('not-valid');
                  $('#refinance-property-value').addClass('valid-input');
                  $('#refinance-property-value').parent().find('.not-valid-msg').hide();
              }

              if ($('#refinance-remaining-debt').val().trim() == '' || getNumericAmount($('#refinance-remaining-debt').val().trim()) == 0) {
                  is_valid = false;
                  $('#refinance-remaining-debt').removeClass('valid-input');
                  $('#refinance-remaining-debt').addClass('not-valid');
                  $('#refinance-remaining-debt').parent().find('.not-valid-msg').show();
              } else {
                  $('#refinance-remaining-debt').removeClass('not-valid');
                  $('#refinance-remaining-debt').addClass('valid-input');
                  $('#refinance-remaining-debt').parent().find('.not-valid-msg').hide();
              }

              if ($('#refinance-current-interest').val().trim() == '' || getNumericAmount($('#refinance-current-interest').val().trim()) == 0) {
                  is_valid = false;
                  $('#refinance-current-interest').removeClass('valid-input');
                  $('#refinance-current-interest').addClass('not-valid');
                  $('#refinance-current-interest').parent().find('.not-valid-msg').show();
              } else {
                  $('#refinance-current-interest').removeClass('not-valid');
                  $('#refinance-current-interest').addClass('valid-input');
                  $('#refinance-current-interest').parent().find('.not-valid-msg').hide();
              }
          }
          return is_valid;
      }();

      if (valid) {
          gotoStep(3);
      }
  });

  $('.mortgage-next-step3').click(function () {
      storeProgress();
      var valid = function () {
          var is_valid = true;
          
          if($('.mortgage_about_you_radios input[type=radio]:checked').length == 0){
              $('.mortgage_about_you_radios .make-a-choice').show();
              is_valid = false;
          }else{
              $('.mortgage_about_you_radios .make-a-choice').hide();
          }
          
          if($('.has-current-debt.mortgage_custom_select--active').length == 0){
              $('.has-current-debt').parent().find('.make-a-choice').first().show();
              is_valid = false;
          }else{
              $('.has-current-debt').parent().find('.make-a-choice').first().hide();
          }
          
          if($('.has-extra-income.mortgage_custom_select--active').length == 0){
              $('.has-extra-income').parent().find('.make-a-choice').first().show();
              is_valid = false;
          }else{
              $('.has-extra-income').parent().find('.make-a-choice').first().hide();
          }
          
          if($('.pay-aliment.mortgage_custom_select--active').length == 0){
              $('.pay-aliment').parent().find('.make-a-choice').first().show();
              is_valid = false;
          }else{
              $('.pay-aliment').parent().find('.make-a-choice').first().hide();
          }
          
          if($('.has-partner.mortgage_custom_select--active').length == 0){
              $('.has-partner').parent().find('.make-a-choice').first().show();
              is_valid = false;
          }else{
              $('.has-partner').parent().find('.make-a-choice').first().hide();
          }
      
          if($('#home-bank').val() == '-1'){
              is_valid = false;
              $('#home-bank').removeClass('valid-input');
              $('#home-bank').addClass('not-valid');
              $('#home-bank').parent().find('.not-valid-msg').show();
          }else{
              $('#home-bank').removeClass('not-valid');
              $('#home-bank').addClass('valid-input');
              $('#home-bank').parent().find('.not-valid-msg').hide();
          }

          if($('#amount-own-money').val().trim() == ''){
              is_valid = false;
              $('#amount-own-money').removeClass('valid-input');
              $('#amount-own-money').addClass('not-valid');
              $('#amount-own-money').parent().find('.not-valid-msg').show();
          }else{
              $('#amount-own-money').removeClass('not-valid');
              $('#amount-own-money').addClass('valid-input');
              $('#amount-own-money').parent().find('.not-valid-msg').hide();
          }

          if($('.has-current-debt.mortgage_custom_select-yes').hasClass('mortgage_custom_select--active')){
              if($('#amount-current-debt').val().trim() == '' || getNumericAmount($('#amount-current-debt').val().trim()) == 0){
                  is_valid = false;
                  $('#amount-current-debt').removeClass('valid-input');
                  $('#amount-current-debt').addClass('not-valid');
                  $('#amount-current-debt').parent().find('.not-valid-msg').last().show();
              }else{
                  $('#amount-current-debt').removeClass('not-valid');
                  $('#amount-current-debt').addClass('valid-input');
                  $('#amount-current-debt').parent().find('.not-valid-msg').last().hide();
              }
          }else{
              $('#amount-current-debt').removeClass('not-valid');
              $('#amount-current-debt').removeClass('valid-input');
              $('#amount-current-debt').parent().find('.not-valid-msg').last().hide();
          }

          if($('#about-you-radio4').is(':checked') == false){
              if($('#monthly-income').val().trim() == ''){
                  is_valid = false;
                  $('#monthly-income').removeClass('valid-input');
                  $('#monthly-income').addClass('not-valid');
                  $('#monthly-income').parent().find('.not-valid-msg').show();
              }else{
                  $('#monthly-income').removeClass('not-valid');
                  $('#monthly-income').addClass('valid-input');
                  $('#monthly-income').parent().find('.not-valid-msg').hide();
              }
          }else{
              $('#monthly-income').removeClass('not-valid');
              $('#monthly-income').removeClass('valid-input');
              $('#monthly-income').parent().find('.not-valid-msg').hide();
          }

          if($('.has-extra-income.mortgage_custom_select-yes').hasClass('mortgage_custom_select--active')){
              if($('#extra-income').val().trim() == '' || getNumericAmount($('#extra-income').val().trim()) == 0){
                  is_valid = false;
                  $('#extra-income').removeClass('valid-input');
                  $('#extra-income').addClass('not-valid');
                  $('#extra-income').parent().find('.not-valid-msg').last().show();
              }else{
                  $('#extra-income').removeClass('not-valid');
                  $('#extra-income').addClass('valid-input');
                  $('#extra-income').parent().find('.not-valid-msg').last().hide();
              }
          }else{
              $('#extra-income').removeClass('not-valid');
              $('#extra-income').removeClass('valid-input');
              $('#extra-income').parent().find('.not-valid-msg').last().hide();
          }

          if($('.pay-aliment.mortgage_custom_select-yes').hasClass('mortgage_custom_select--active')){
              if($('#amount-aliment').val().trim() == '' || getNumericAmount($('#amount-aliment').val().trim()) == 0){
                  is_valid = false;
                  $('#amount-aliment').removeClass('valid-input');
                  $('#amount-aliment').addClass('not-valid');
                  $('#amount-aliment').parent().find('.not-valid-msg').last().show();
              }else{
                  $('#amount-aliment').removeClass('not-valid');
                  $('#amount-aliment').addClass('valid-input');
                  $('#amount-aliment').parent().find('.not-valid-msg').last().hide();
              }
          }else{
              $('#amount-aliment').removeClass('not-valid');
              $('#amount-aliment').removeClass('valid-input');
              $('#amount-aliment').parent().find('.not-valid-msg').last().hide();
          }

          if($('.has-partner.mortgage_custom_select-yes').hasClass('mortgage_custom_select--active')){
              if($('.partner-has-extra-income.mortgage_custom_select--active').length == 0){
                  $('.partner-has-extra-income').parent().find('.make-a-choice').first().show();
                  is_valid = false;
              }else{
                  $('.partner-has-extra-income').parent().find('.make-a-choice').first().hide();
              }
              
              if($('.partner-has-debt.mortgage_custom_select--active').length == 0){
                  $('.partner-has-debt').parent().find('.make-a-choice').first().show();
                  is_valid = false;
              }else{
                  $('.partner-has-debt').parent().find('.make-a-choice').first().hide();
              }
          
              if($('#partner-monthly-income').val().trim() == ''){
                  is_valid = false;
                  $('#partner-monthly-income').removeClass('valid-input');
                  $('#partner-monthly-income').addClass('not-valid');
                  $('#partner-monthly-income').parent().find('.not-valid-msg').show();
              }else{
                  $('#partner-monthly-income').removeClass('not-valid');
                  $('#partner-monthly-income').addClass('valid-input');
                  $('#partner-monthly-income').parent().find('.not-valid-msg').hide();
              }

              if($('.partner-has-extra-income.mortgage_custom_select-yes').hasClass('mortgage_custom_select--active')) {
                  if($('#partner-amount-extra-income').val().trim() == '' || getNumericAmount($('#partner-amount-extra-income').val().trim()) == 0){
                      is_valid = false;
                      $('#partner-amount-extra-income').removeClass('valid-input');
                      $('#partner-amount-extra-income').addClass('not-valid');
                      $('#partner-amount-extra-income').parent().find('.not-valid-msg').last().show();
                  }else{
                      $('#partner-amount-extra-income').removeClass('not-valid');
                      $('#partner-amount-extra-income').addClass('valid-input');
                      $('#partner-amount-extra-income').parent().find('.not-valid-msg').last().hide();
                  }
              }else{
                  $('#partner-amount-extra-income').removeClass('not-valid');
                  $('#partner-amount-extra-income').removeClass('valid-input');
                  $('#partner-amount-extra-income').parent().find('.not-valid-msg').last().hide();
              }

              if($('.partner-has-debt.mortgage_custom_select-yes').hasClass('mortgage_custom_select--active')) {
                  if($('#partner-monthly-redeem').val().trim() == '' || getNumericAmount($('#partner-monthly-redeem').val().trim()) == 0){
                      is_valid = false;
                      $('#partner-monthly-redeem').removeClass('valid-input');
                      $('#partner-monthly-redeem').addClass('not-valid');
                      $('#partner-monthly-redeem').parent().find('.not-valid-msg').last().show();
                  }else{
                      $('#partner-monthly-redeem').removeClass('not-valid');
                      $('#partner-monthly-redeem').addClass('valid-input');
                      $('#partner-monthly-redeem').parent().find('.not-valid-msg').last().hide();
                  }
              }else{
                  $('#partner-monthly-redeem').removeClass('not-valid');
                  $('#partner-monthly-redeem').removeClass('valid-input');
                  $('#partner-monthly-redeem').parent().find('.not-valid-msg').last().hide();
              }

          }else{
              $('#partner-monthly-income').removeClass('not-valid');
              $('#partner-monthly-income').removeClass('valid-input');
              $('#partner-monthly-income').parent().find('.not-valid-msg').hide();
              $('#partner-amount-extra-income').removeClass('not-valid');
              $('#partner-amount-extra-income').removeClass('valid-input');
              $('#partner-amount-extra-income').parent().find('.not-valid-msg').hide();
              $('#partner-monthly-redeem').removeClass('not-valid');
              $('#partner-monthly-redeem').removeClass('valid-input');
              $('#partner-monthly-redeem').parent().find('.not-valid-msg').hide();
          }
          return is_valid;
      }();

      if (valid) {
          $('.mortgage-next-step3').attr('disabled', 'disabled');
          $('.mortgage-next-step3').hide();
          $('#button-loader').show();
          $.ajax({
              url: ajaxurl,
              type: 'post',
              data: {
                  payload: JSON.stringify(collectAllData()),
                  action: 'handle_mg_form_submission'
              },
              success: function(x){
                  setEmailAddressStep4();
                  gotoStep(4);
              },
              error: function(x){
                  alert('Error: ' + x );
                  $('.mortgage-next-step3').removeAttr('disabled');
                  $('#button-loader').hide();
                  $('.mortgage-next-step3').show();
              }
          });
      }
  });

  collectAllData = function(){
      var data = {
          step1:{
              selected_configurations: selection,
              salutation: $('#male_radio').is(':checked') ? 1 : 2,
              first_name: $('#br_form_fname').val(),
              last_name: $('#br_form_lname').val(),
              email: $('#br_form_email').val(),
              phone: $('#br_form_phone').val(),
              street: $('#br_form_street').val(),
              house_number: $('#br_form_housenumber').val(),
              zipcode: $('#br_form_zipcode').val(),
              city: $('#br_form_city').val(),
              availability: '',
              comments: ''
          },
          step2: {
              situation: $('.mortgage-situation-selection--active').attr('data-options'),
              search_house_maximum_loan: $('#search-radio1').is(':checked'),
              search_house_best_mg_fit: $('#search-radio2').is(':checked'),
              search_house_both_questions: $('#search-radio3').is(':checked'),
              house_found_bidding: $('#found-radio1').is(':checked'),
              house_found_bidding_accepted: $('#found-radio2').is(':checked'),
              house_found_better_interest: $('#found-radio3').is(':checked'),
              house_found_finance_problems: $('#found-radio4').is(':checked'),
              house_found_bidding_offer: $('#house-found-loan-amount-to-offer').val(),
              house_found_bidding_accepted_offered: $('#house-found-loan-amount-offered').val(),
              house_found_better_interest_amount: $('#house-found-loan-amount').val(),
              house_found_better_interest_rate_offered: $('#house-found-interest-offered').val(),
              house_found_better_interest_formula: $('#house-found-formula-offered').val(),
              house_found_better_interest_duration: $('#house-found-duration-offered').val(),
              house_found_finance_problems_purchase_price: $('#house-found-loan-purchase-amount').val(),
              refinance_house_current_value: $('#refinance-property-value').val(),
              refinance_house_current_debt: $('#refinance-remaining-debt').val(),
              refinance_house_current_interest: $('#refinance-current-interest').val()
          },
          step3: {
              home_bank: $('#home-bank').val(),
              own_deposit: $('#amount-own-money').val(),
              has_current_debt: $('.has-current-debt.mortgage_custom_select--active').hasClass('mortgage_custom_select-yes'),
              current_monthly_redeem: $('#amount-current-debt').val(),
              buy_with_partner: $('.has-partner.mortgage_custom_select--active').hasClass('mortgage_custom_select-yes'),
              buyer_income_type_employee: $('#about-you-radio1').is(':checked'),
              buyer_income_type_self_employed: $('#about-you-radio2').is(':checked'),
              buyer_income_type_other: $('#about-you-radio3').is(':checked'),
              buyer_income_type_none: $('#about-you-radio4').is(':checked'),
              buyer_monthly_income: $('#monthly-income').val(),
              buyer_has_other_monthly_income: $('.has-extra-income.mortgage_custom_select--active').hasClass('mortgage_custom_select-yes'),
              buyer_amount_other_monthly_income: $('#extra-income').val(),
              buyer_pays_alimentation: $('.pay-aliment.mortgage_custom_select--active').hasClass('mortgage_custom_select-yes'),
              buyer_amount_monthly_alimentation: $('#amount-aliment').val(),
              partner_monthly_income: $('#partner-monthly-income').val(),
              partner_has_other_monthly_income: $('.partner-has-extra-income.mortgage_custom_select--active').hasClass('mortgage_custom_select-yes'),
              partner_amount_other_monthly_income: $('#partner-amount-extra-income').val(),
              partner_has_debt: $('.partner-has-debt.mortgage_custom_select--active').hasClass('mortgage_custom_select-yes'),
              partner_current_monthly_redeem: $('#partner-monthly-redeem').val()
          }
      };
      return data;
  };

  var setEmailAddressStep4 = function(){
      $('#mail-receiver').attr('href', 'mailto:' + $('#br_form_email').val());
      $('#mail-receiver').html($('#br_form_email').val());
  };

  var gotoStep = function (x) {
      window.location.hash = '#step=' + x;
  };
  
  $(window).on('hashchange', function() {
      var x = location.hash.split('step=')[1];
      var steps = [1, 2, 3, 4];
      steps.forEach(function (s) {
          $('.step' + s).hide();
      });
      $('.step' + x).show();
      window.scrollTo(0, 0);
  });

  function validateEmail(email) {
      var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
      return re.test(String(email).toLowerCase());
  }
  
});

function getNumericAmount(x){
  x = x.split(',').join('').split('.').join('').split(' ').join('').split('€').join('').split('%').join('');
  x = parseInt(x = Math.abs(Number(x) || 0).toFixed(0)).toString();
  return x;
}

var ajaxurl = window.mortgages.ajax_url;

var collectAllData;