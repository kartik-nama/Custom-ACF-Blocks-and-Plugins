jQuery(document).ready(function($) {
(function(factory) {
	'use strict';

	if (typeof define === 'function' && define.amd) {
		// AMD. Register as an anonymous module.
		define(['jquery'], factory);
	}
	else if (typeof exports === 'object') {
		// CommonJS
		factory(require('jquery'));
	} else {
		// Browser globals
		factory(jQuery);
	}
} (function($) {
	'use strict';

	/**
	 * Range feature detection
	 * @return {Boolean}
	 */
	function supportsRange() {
		var input = document.createElement('input');
		input.setAttribute('type', 'range');
		return input.type !== 'text';
	}

	var pluginName = 'finalo2',
		pluginInstances = [],
		inputrange = supportsRange(),
		defaults = {
			polyfill: true,
			rangeClass: 'finaloslider',
			disabledClass: 'finaloslider--disabled',
			fillClass: 'finaloslider__fill',
			handleClass: 'finaloslider__handle',
			startEvent: ['mousedown', 'touchstart', 'pointerdown'],
			moveEvent: ['mousemove', 'touchmove', 'pointermove'],
			endEvent: ['mouseup', 'touchend', 'pointerup']
		};

	function delay(fn, wait) {
		var args = Array.prototype.slice.call(arguments, 2);
		return setTimeout(function(){ return fn.apply(null, args); }, wait);
	}

	function debounce(fn, debounceDuration) {
		debounceDuration = debounceDuration || 100;
		return function() {
			if (!fn.debouncing) {
				var args = Array.prototype.slice.apply(arguments);
				fn.lastReturnVal = fn.apply(window, args);
				fn.debouncing = true;
			}
			clearTimeout(fn.debounceTimeout);
			fn.debounceTimeout = setTimeout(function(){
				fn.debouncing = false;
			}, debounceDuration);
			return fn.lastReturnVal;
		};
	}

	function Plugin(element, options) {
		this.$window	= $(window);
		this.$document  = $(document);
		this.$element   = $(element);
		this.options	= $.extend( {}, defaults, options );
		this._defaults  = defaults;
		this._name	  = pluginName;
		this.startEvent = this.options.startEvent.join('.' + pluginName + ' ') + '.' + pluginName;
		this.moveEvent  = this.options.moveEvent.join('.' + pluginName + ' ') + '.' + pluginName;
		this.endEvent   = this.options.endEvent.join('.' + pluginName + ' ') + '.' + pluginName;
		this.polyfill   = this.options.polyfill;
		this.onInit	 = this.options.onInit;
		this.onSlide	= this.options.onSlide;
		this.onSlideEnd = this.options.onSlideEnd;

		if (this.polyfill) {
			if (inputrange) { return false; }
		}

		this.identifier = 'js-' + pluginName + '-' +(+new Date());
		this.min		= parseFloat(this.$element[0].getAttribute('min') || 0);
		this.max		= parseFloat(this.$element[0].getAttribute('max') || 100);
		this.value	  = parseFloat(this.$element[0].value || this.min + (this.max-this.min)/2);
		this.step	   = parseFloat(this.$element[0].getAttribute('step') || 1);
		this.$fill	  = $('<div class="' + this.options.fillClass + '" />');
		this.$handle	= $('<div class="' + this.options.handleClass + '" />');
		this.$range	 = $('<div class="' + this.options.rangeClass + '" id="' + this.identifier + '" />').insertAfter(this.$element).prepend(this.$fill, this.$handle);

		this.$element.css({
			'position': 'absolute',
			'width': '1px',
			'height': '1px',
			'overflow': 'hidden',
			'opacity': '0'
		});

		this.handleDown = $.proxy(this.handleDown, this);
		this.handleMove = $.proxy(this.handleMove, this);
		this.handleEnd  = $.proxy(this.handleEnd, this);

		this.init();

		var _this = this;
		
		this.$window.on('resize' + '.' + pluginName, debounce(function() {
			delay(function() { _this.update(); }, 300);
		}, 20));

		this.$document.on(this.startEvent, '#' + this.identifier + ':not(.' + this.options.disabledClass + ')', this.handleDown);

		this.$element.on('change' + '.' + pluginName, function(e, data) {
			if (data && data.origin === pluginName) {
				return;
			}

			var value = e.target.value,
				pos = _this.getPositionFromValue(value);
			_this.setPosition(pos);
		});
	}

	Plugin.prototype.init = function() {
		if (this.onInit && typeof this.onInit === 'function') {
			this.onInit();
		}
		this.update();
	};

	Plugin.prototype.attributes = function() {
		var e = this.$element;
		
		this.min = parseFloat(e.attr('min'));
		this.max = parseFloat(e.attr('max'));
		this.value = parseFloat(e.attr('value'));

		if (this.value > this.max) this.setValue(this.max);
		if (this.value < this.min) this.setValue(this.min);
		if (this.value > this.min && this.value > this.min) this.setValue(this.value);
		
		this.update();
	};
	
	Plugin.prototype.update = function() {
		this.handleWidth	= this.$handle[0].offsetWidth;
		this.rangeWidth	 = this.$range[0].offsetWidth;
		this.maxHandleX	 = this.rangeWidth - this.handleWidth;
		this.grabX		  = this.handleWidth / 2;
		this.position	   = this.getPositionFromValue(this.value);

		if (this.$element[0].disabled) {
			this.$range.addClass(this.options.disabledClass);
		} else {
			this.$range.removeClass(this.options.disabledClass);
		}

		this.setPosition(this.position);
	};
	
	Plugin.prototype.update_value = function() {
		
		
		this.position		= this.getPositionFromValue(this.value);
		
	};

	Plugin.prototype.handleDown = function(e) {
		e.preventDefault();
		this.$document.on(this.moveEvent, this.handleMove);
		this.$document.on(this.endEvent, this.handleEnd);

		if ((' ' + e.target.className + ' ').replace(/[\n\t]/g, ' ').indexOf(this.options.handleClass) > -1) {
			return;
		}

		var posX = this.getRelativePosition(this.$range[0], e),
			handleX = this.getPositionFromNode(this.$handle[0]) - this.getPositionFromNode(this.$range[0]);

		this.setPosition(posX - this.grabX);

		if (posX >= handleX && posX < handleX + this.handleWidth) {
			this.grabX = posX - handleX;
		}
	};

	Plugin.prototype.handleMove = function(e) {
		e.preventDefault();
		var posX = this.getRelativePosition(this.$range[0], e);
		
		this.setPosition(posX - this.grabX);
	};

	Plugin.prototype.handleEnd = function(e) {
		e.preventDefault();
		this.$document.off(this.moveEvent, this.handleMove);
		this.$document.off(this.endEvent, this.handleEnd);

		if (this.onSlideEnd && typeof this.onSlideEnd === 'function') {
			this.onSlideEnd(this.position, this.value);
		}
	};

	Plugin.prototype.cap = function(pos, min, max) {
		if (pos < min) { return min; }
		if (pos > max) { return max; }
		return pos;
	};

	Plugin.prototype.setPosition = function(pos) {
		var value, left;

		value = (this.getValueFromPosition(this.cap(pos, 0, this.maxHandleX)) / this.step) * this.step;
		left = this.getPositionFromValue(value);

		this.$fill[0].style.width = (left + this.grabX)  + 'px';
		this.$handle[0].style.left = left + 'px';
		
		this.setValue(value);

		this.position = left;
		this.value = value;

	};

	Plugin.prototype.getPositionFromNode = function(node) {
		var i = 0;
		while (node !== null) {
			i += node.offsetLeft;
			node = node.offsetParent;
		}
		return i;
	};

	Plugin.prototype.getRelativePosition = function(node, e) {
		return (e.pageX || e.originalEvent.clientX || e.originalEvent.touches[0].clientX || e.currentPoint.x) - this.getPositionFromNode(node);
	};

	Plugin.prototype.getPositionFromValue = function(value) {
		var percentage, pos;
		percentage = (value - this.min)/(this.max - this.min);
		pos = percentage * this.maxHandleX;
		
		return pos;
	};

	Plugin.prototype.getValueFromPosition = function(pos) {
		var percentage, value;
		percentage = ((pos) / (this.maxHandleX || 1));
		value = this.step * Math.round((((percentage) * (this.max - this.min)) + this.min) / this.step);
		return Number((value).toFixed(2));
	};

	Plugin.prototype.setValue = function(value) {
		if (value !== this.value) {
			this.$element.val(value).trigger('change', {origin: pluginName});
		}
	};

	Plugin.prototype.destroy = function() {
		this.$document.off(this.startEvent, '#' + this.identifier, this.handleDown);
		this.$element
			.off('.' + pluginName)
			.removeAttr('style')
			.removeData('plugin_' + pluginName);

		if (this.$range && this.$range.length) {
			this.$range[0].parentNode.removeChild(this.$range[0]);
		}

		pluginInstances.splice(pluginInstances.indexOf(this.$element[0]),1);
		if (!pluginInstances.length) {
			this.$window.off('.' + pluginName);
		}
	};

	$.fn[pluginName] = function(options) {
		return this.each(function() {
			var $this = $(this),
				data  = $this.data('plugin_' + pluginName);

			if (!data) {
				$this.data('plugin_' + pluginName, (data = new Plugin(this, options)));
				pluginInstances.push(this);
			}

			if (typeof options === 'string') {
				data[options]();
			}
		});
	};

}));
});

var finalo2_loan_selector = 'form#finalo2_form';
var finalo2_slider_selector = 'div.finalo2-range';
var current_calc = {};
var selected_bank;

function finalo2Calculate(e) {

	// Change relevent element's output value
	var el			= jQuery(this.slider);
	
	var $			= jQuery,
		form		= el.closest(finalo2_loan_selector),
		rates		= fin_rates2,
		sliders		= form.find(finalo2_slider_selector),
		principal	= $('#loanamount2').val() || parseFloat(rates.loaninitial),
		term		= $('#loanterm2').val() || parseFloat(rates.terminitial),
		sortby		= $("input[name='sorting']:checked").val(),
		ratepay		= $("input[name='ratepay1']:checked").val(),
		cartype		= $("input[name='cartype']:checked").val(),
		carage		= $("#carage").val();
	
	// Output principal
	amount = finalo2_doubledigit(principal, false);
	$('.finalo2-principal output').text(amount);
	$('.finalo2-principal .principal-input').val(amount);

	// Output term
	$('.finalo2-term output').text(term);
	
	// Checks if filters active
	var filters = {
		'filter1':$('input#filter1').is(':checked'),
		'filter2':$('input#filter2').is(':checked'),
		'filter3':$('input#filter3').is(':checked'),
		'filter4':$('input#filter4').is(':checked'),
		'filter5':$('input#filter5').is(':checked'),
		'filter6':$('input#filter6').is(':checked')
	};

	// Loop through all banks
	var bank,
		num			= 0,
		row			= '',
		rc			= 0,
		monthly		= 0,
		mininterest	= 0,
		total		= {},
		companys	= [];
	
	$('.finalo2_rates').empty();

	for (i in rates.rates) {

		data = Object.assign({},rates.rates[i]);

		if (parseInt(data.min_term) > term) continue;
		if (parseInt(data.max_term) < term) continue;

		if (parseInt(data.min_loan) > principal) continue;
		if (parseInt(data.max_loan) < principal) continue;
		
		// Apply filters
		if (filters.filter1 && !data.filter1)  continue;
		if (filters.filter2 && !data.filter2)  continue;
		if (filters.filter3 && !data.filter3)  continue;
		if (filters.filter4 && !data.filter4)  continue;
		if (filters.filter5 && !data.filter5)  continue;
		if (filters.filter6 && !data.filter6)  continue;

		//data.total = finalo2_amortisation(principal,term, data);

		companys.push(data);
	}

	function unshiftdata() {
		data = Object.assign({}, rates.rates[0]);
		// data.total = finalo1_amortisation(principal, term, data);
		companys.unshift(data);
	}
	console.log(rates.shortcode_enable);
	if (rates.shortcode_enable) {
		unshiftdata();
	}

	switch (sortby) {
		case 'payment':
			companys.sort(function(a,b) {return a.total.sortpay - b.total.sortpay;});
		break;
		case 'rating':
			companys.sort(function(a,b) {return b.rating - a.rating;});
		break;
		case 'company':
			companys.sort(function(a,b) { if (b.name < a.name) return 1;return -1;});
		break;
	}
	
	// Loop through companies
	for (i in companys) {
		
		company = companys[i];

		//var total = company.total;
		
		row = '';
		// Lets build a row
		if (num == 0) {
			row += '<div class="top-deal-holder">';
			row += '<div class="top-deal-title">Top deal</div>';
		}
		row  += '<div class="finalo_box">';
		
			row += '<div class="numbering">'+(num+1)+'</div>';

			row  += '<div class="header-row">';
				row  += '<div class="company_logo mobile"><span><img src="'+company.logo+'" alt="'+company.bank_name+'"></span></div>';
				row  += '<div class="company_name">'+company.bank_name+'</div>';
				row  += '<div class="desktop">';
					row  += '<div class="company_rating">'+company.rating+'</div>';
					row  += '<div class="company_link"><a href="'+company.post+'">'+rates.reviewlabel+'</a></div>';
				row  += '</div>';
			row  += '</div>';

			row  += '<div class="mobile">';
				row  += '<div class="mobile_details">';
					row += '<div class="company_details payment">'+rates.jaarkostlabel+'<br><b>'+rates.currency+company.rate+'</b></div>';

					row  += '<div>';
						row  += '<div class="company_rating">'+company.rating+'</div>';
						row  += '<div class="company_link"><a href="'+company.post+'">'+rates.reviewlabel+'</a></div>';
					row  += '</div>';
				row  += '</div>';
			row  += '</div>';

			row  += '<div class="toprow">';
				row  += '<div class="company_logo desktop"><span><img src="'+company.logo+'" alt="'+company.bank_name+'"></span></div>';
				row += '<div class="company_details payment desktop">'+rates.jaarkostlabel+'<br><b>'+rates.currency+company.rate+'</b></div>';
			
				row += '<div class="holder">';
					row += '<div class="compare-checkbox"><label for="'+company.bank_name + num +'"><input type="checkbox" id="'+company.bank_name + num+'"  value="' + company.id + '" name="'+company.bank_name + num+'"><span class="chackbox-label">'+rates.comparelabel+'</span></label></div>';
				
					row  += '<div class="company_apply"><a href= "'+company.bank_link+'">'+rates.applylabel+'</a></div>';
				row  += '</div>';
			row  += '</div>';
		row  += '</div>';
		
		if (num == 0) {
			row += '</div">';
		}
		$('.finalo2_rates').append(row);
		
		num++;
		
		//rc++;
	}
	
	// Show/Hide Filters
	if (num == 0) {
		$('.no-offers').show();
	} else  {
		$('.no-offers').hide();
		
	}

}

function finalo2_amortisation(principal, term, row) {
	var P	= principal;
	var Q	= term;
	var A	= row.rate;
	var J	= A * .01 / 12;
	var R 	= (J * P) / (1 - Math.pow(1 + J,-Q)) || 0;
	var T   = R * term;
	var total = [];
	var X = finalo2_doubledigit(R,true) || 0;
	var Y = finalo2_doubledigit(T,true) || 0;
	var Z = finalo2_doubledigit((T-P),true) || 0;
	
	return {'sortpay':T,'payment':X,'total':Y,'interest':Z};
}

function finalo2_doubledigit(num,float) {
	
	var num = parseFloat(num);
	
	decimals = float == true ? 2 : 0;
	
	return (num
		.toFixed(decimals) // always two decimal digits
		.replace('.', ',') // replace decimal point character with ,
		.replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.')
	) // use . as a separator
	
}

jQuery(document).ready(function($) {
	
	console.log('here');

	/* Select all relevant loan slider forms */
	$(finalo2_loan_selector).each(function() {

		/* Initialize sliders */
		var sliders = $(this).find('[data-finalo2]'), x = $(this);

		sliders.change(finalo2Calculate);
		sliders.finalo2({polyfill:false});
		
		//$('#sortby').change(finalo2Calculate);
		
		x.find('.circle-control').click(function() {
			var holder	= $(this).closest('.finalo-range'),
				range	= holder.find('input'),
				newVal	= parseFloat(range.val()),
				step	= parseFloat(range.attr('step')),
				min		= parseFloat(range.attr('min')),
				max		= parseFloat(range.attr('max'));
			
			if ($(this).hasClass('finalo-down')) { // reduce the slider value
				newVal = newVal - step;
				if (newVal > min) range.val(newVal);
				else range.val(min);
			} else { // raise the slider value
				newVal = newVal + step;
				if (newVal < max) range.val(newVal);
				else range.val(max);
			}
			
			range.change();
		});
		
		$('.ratepay2').change(function() {
			finalo2Calculate();
		});
		
		$('.filterlabel').change(function() {
			finalo2Calculate();
		});
        
        $('.filterboxlabel').click(function(e) {
        if ($('.filterbox').is(':visible')) {
			$('.filterbox').slideUp('slow');
            $('.filterboxlabel').html('Show Filters');
		} else {
			$('.filterbox').slideDown('slow');
            $('.filterboxlabel').html('Hide Filter');
		} 
    });
		
	finalo2Calculate();
		
	});

});

String.prototype.addSpaces = function() {
	var str = this.split('.');
	if (str[0].length >= 4) {
		str[0] = str[0].replace(/(\d)(?=(\d{3})+$)/g, '$1 ');
	}
	return str.join('.');
}
String.prototype.removeSpaces = function() {
	return this.replace(/ /g,'');
}