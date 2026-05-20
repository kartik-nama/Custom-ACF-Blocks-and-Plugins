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

	var pluginName = 'finalo12',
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

var finalo12_loan_selector = 'form#finalo12_form';
var finalo12_slider_selector = 'div.finalo12-range';
var current_calc = {};
var selected_bank;

function finalo12Calculate(e) {

	// Change relevent element's output value
	var $			= jQuery,
		fin			= 12,
		rates		= fin_rates12,
		sort		= $("#sorting12").val(),
		num			= 0,
		row			= '',
		companys	= [];
	
	$('.finalo12_rates').empty();

	for (i in rates.rates) {
		data = Object.assign({},rates.rates[i]);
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
	switch (sort) {
		case '0':
			companys.sort(function(a,b) {return a.brente - b.brente;});
		break;
		case '1':
			companys.sort(function(a,b) {return a.grente - b.grente;});
		break;
		case '2':
			companys.sort(function(a,b) {return a.instapkosten - b.instapkosten;});
		break;
	}
	
	// Loop through companies
	for (i in companys) {
		
		company = companys[i];

		var total = company.total;
		
		row = '';
		// Lets build a row
		if (num == 0 && rates.shortcode_enable) {
			row += '<div class="top-deal-holder">';
			row += '<div class="top-deal-title">Top deal</div>';
		}
		row  += '<div class="finalo_box" data-id="' + company.id + '">';
		
		row += '<div class="numbering">'+(num+1)+'</div>';

		row  += '<div class="header-row">';
			row  += '<div class="company_logo mobile"><span><img src="'+company.logo+'" alt="'+company.bank_name+'"></span></div>';
			row  += '<div class="company_name">'+company.bank_name+'</div>';
		row  += '</div>';
		
		row  += '<div class="toprow">';
			row  += '<div class="company_logo desktop"><span><img src="'+company.logo+'" alt="'+company.bank_name+'"></span></div>';

			row += '<div class="company-details-holder desktop">';
				row += '<div class="company_details rate">'+rates.brentecaption+'<br><b>'+finalo_percentage(company.brente)+'%</b></div>';
				row += '<div class="company_details rate">'+rates.grentecaption+'<br><b>'+finalo_percentage(company.grente)+'%</b></div>';
				row += '<div class="company_details rate">'+rates.instapkostencaption+'<br><b>€'+company.instapkosten+'</b></div>';
			row  += '</div>';

			row += '<div class="holder">';
				row += '<div class="compare-checkbox"><label for="'+company.bank_name + num +'"><input type="checkbox" id="'+company.bank_name + num+'"  value="' + company.id + '" name="'+company.bank_name + num+'"><span class="chackbox-label">'+rates.comparelabel+'</span></label></div>';
			
				row  += '<div class="company_apply"><a href= "'+company.bank_link+'">'+rates.applylabel+'</a></div>';
			row  += '</div>';
		row  += '</div>';
		
			row  += '<div class="mobile">';
				row  += '<div class="mobile_details border-bottom">';
					row += '<div class="company_details rate">'+rates.brentecaption+'<br><b>'+finalo_percentage(company.brente)+'%</b></div>';
					row += '<div class="company_details rate">'+rates.grentecaption+'<br><b>'+finalo_percentage(company.grente)+'%</b></div>';
					row += '<div class="company_details rate">'+rates.instapkostencaption+'<br><b>€'+company.instapkosten+'</b></div>';
				row  += '</div>';
			row  += '</div>';
		
		row  += '</div>';
		if (num == 0 && rates.shortcode_enable) {
			row += '</div">';
		}
		
		$('.finalo12_rates').append(row);
		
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

function finalo12_doubledigit(num,float) {
	
	decimals = float ? 2 : 0;
	
	var num = parseFloat(num).toFixed(decimals);

	return (num
		.replace('.', ',') // replace decimal point character with ,
		.replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.')
	) // use . as a separator
	
}


function finalo_percentage(num) {
	
	return num.replace('.', ',').replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.');

}

jQuery(document).ready(function($) {

	/* Select all relevant loan slider forms */
	$(finalo12_loan_selector).each(function() {
		
		$('#sorting12').change(function() {
			finalo12Calculate();
		});

		finalo12Calculate();
		
	});

	// $(document).on('click', '.compare-checkbox input', function() {
    //     let compare_str = Cookies.get('finalo_compare_list');
    //     let compare_arr = compare_str ? compare_str.split(',') : [];
    //     let card_block = $(this).closest('.finalo_box');
    //     let id = '' + card_block.data('id');
    //     let compare_block = $('.products-compare-block');
    //     let item_block = compare_block.find('.item.empty:first');
    //     if (this.checked) {
    //         if (compare_arr.length < 3
    //             && !compare_arr.includes(id)
    //             && item_block.length
    //         ) { 
    //             for (let i = 0; i < fin_rates12.rates.length; i++) {
    //                 if (id == fin_rates12.rates[i].id) {
    //                     let company = fin_rates12.rates[i];
    //                     let bank_str = '<div class="logo-block">' +
    //                         '<img src="'+company.logo+'" alt="'+company.bank_name+'">' +
    //                         '</div><div class="payment">' +
    //                         fin_rates12.instapkostencaption+'<br><b>€'+company.instapkosten+'</b>' +
    //                         '</div><button type="button" class="remove-btn"></button>';
    //                     item_block.html(bank_str).removeClass('empty').data('id', id);
    //                     compare_arr.push(id);
	// 	                Cookies.set('finalo_compare_list', compare_arr.join(','));
    //                     break;
    //                 }
    //             }
    //         }
    //     }
    // });

    // $(document).on('click', '.products-compare-block .remove-btn', function() {
    //     let item_block = $(this).closest('.item');
	// 	console.log('item_block');
	// 	//return 1;
    //     let id = '' + item_block.data('id');
    //     let compare_str = Cookies.get('finalo_compare_list');
    //     let compare_arr = compare_str ? compare_str.split(',') : [];
    //     let ind = compare_arr.indexOf(id);
    //     if (-1 != ind) {
    //         compare_arr.splice(ind, 1);
    //         Cookies.set('finalo_compare_list', compare_arr.join(','));
    //     }
    //     item_block.html('').addClass('empty');
    // });

});