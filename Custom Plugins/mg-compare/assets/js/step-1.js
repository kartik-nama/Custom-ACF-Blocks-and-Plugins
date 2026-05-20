var selection = window.mortgages.configuration ? [window.mortgages.configuration] : window.mortgages.configuration;

jQuery(document).ready(function($){
    if (selection) {
        $('.not-valid-msg').hide();
        var populateSelection = function(){
            $('#selections .br-selected').remove();
            $('.br-select').remove();
            var i = 0;
            selection.forEach(function(x){
                i++;
                var config = function(){
                    for (var i=0; i < results.length; i++) {
                        if (results[i].id == x) {
                            return results[i];
                        }
                    }
                }();
    
                var bank = function(){
                    for (var i=0; i < banks.length; i++) {
                        if (banks[i].id == config.mortgage_provider_id) {
                            return banks[i];
                        }
                    }
                }();
    
                var template = $('#br-selected-template').html();
                template = template.replace('{count}', i);
                template = template.replace('{logo_url}', bank.logo_url);
                template = template.replace('{interest_rate}', config.interest_rate);
                template = template.replace('{conf}', config.id);
                $('#selections').append(template);
            });
    
            if(selection.length == 3){
                return;
            }
    
            var select = $('#select-next').html();
            select = select.replace('{count}', i + 1);
    
            var possible_banks = function () {
                var b = [];
                results.forEach(function (r) {
                    if (selection.indexOf(parseInt(r.id)) == -1) {
                        for (var q=0; q < banks.length; q++) {
                            if (banks[q].id == r.mortgage_provider_id) {
                                banks[q].lowest_interest = r.interest_rate;
                                b.push(banks[q]);
                            }
                        }
                    }
                });
                return b;
            }().sort(function(x, y){
                return x.name.toLowerCase() > y.name.toLowerCase() ? 1 : -1;
            });
    
            var top_banks_options = [];
            var normal_banks_options = [];
            possible_banks.forEach(function(b){
                var option = '<option value="{v}">{name}</option>';
                option = option.replace('{v}', b.id);
                option = option.replace('{name}', b.name); //+ ' vanaf - rentepercentage ' + b.lowest_interest + '%'
                if(b.top_bank){
                    top_banks_options.push(option);
                }else{
                    normal_banks_options.push(option);
                }
            });
            
            var options = '<optgroup label="' + window.mortgages.i18n.top_banks + '">' + top_banks_options.join('') + '</optgroup>';
            options += '<optgroup label="' + window.mortgages.i18n.other_banks + '">' + normal_banks_options.join('') + '</optgroup>';
    
            select = select.replace('{options}', options);
            $(select).insertAfter('#selections');
    
        };
    
        populateSelection();
    
        $(document).on('click', '.br-selected__delete', function(){
            // console.log(selection.indexOf(parseInt($(this).attr('data-configuration'))));
            selection.splice(selection.indexOf(parseInt($(this).attr('data-configuration'))), 1);
            populateSelection();
        });
    
        $(document).on('change', '#bank-selector', function(){
            var bank_id = $(this).val();
            $(results).each(function(i, el){
                if(el.mortgage_provider_id == bank_id){
                    selection.push(parseInt(el.id));
                }
            });
            populateSelection();
        });
    }


});