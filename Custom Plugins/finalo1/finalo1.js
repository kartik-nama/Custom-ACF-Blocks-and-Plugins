jQuery(document).ready(function ($) {
	(function (factory) {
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
	}(function ($) {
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

		var pluginName = 'finalo1',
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
			return setTimeout(function () { return fn.apply(null, args); }, wait);
		}

		function debounce(fn, debounceDuration) {
			debounceDuration = debounceDuration || 100;
			return function () {
				if (!fn.debouncing) {
					var args = Array.prototype.slice.apply(arguments);
					fn.lastReturnVal = fn.apply(window, args);
					fn.debouncing = true;
				}
				clearTimeout(fn.debounceTimeout);
				fn.debounceTimeout = setTimeout(function () {
					fn.debouncing = false;
				}, debounceDuration);
				return fn.lastReturnVal;
			};
		}

		function Plugin(element, options) {
			this.$window = $(window);
			this.$document = $(document);
			this.$element = $(element);
			this.options = $.extend({}, defaults, options);
			this._defaults = defaults;
			this._name = pluginName;
			this.startEvent = this.options.startEvent.join('.' + pluginName + ' ') + '.' + pluginName;
			this.moveEvent = this.options.moveEvent.join('.' + pluginName + ' ') + '.' + pluginName;
			this.endEvent = this.options.endEvent.join('.' + pluginName + ' ') + '.' + pluginName;
			this.polyfill = this.options.polyfill;
			this.onInit = this.options.onInit;
			this.onSlide = this.options.onSlide;
			this.onSlideEnd = this.options.onSlideEnd;

			if (this.polyfill) {
				if (inputrange) { return false; }
			}

			this.identifier = 'js-' + pluginName + '-' + (+new Date());
			this.min = parseFloat(this.$element[0].getAttribute('min') || 0);
			this.max = parseFloat(this.$element[0].getAttribute('max') || 100);
			this.value = parseFloat(this.$element[0].value || this.min + (this.max - this.min) / 2);
			this.step = parseFloat(this.$element[0].getAttribute('step') || 1);
			this.$fill = $('<div class="' + this.options.fillClass + '" />');
			this.$handle = $('<div class="' + this.options.handleClass + '" />');
			this.$range = $('<div class="' + this.options.rangeClass + '" id="' + this.identifier + '" />').insertAfter(this.$element).prepend(this.$fill, this.$handle);

			this.$element.css({
				'position': 'absolute',
				'width': '1px',
				'height': '1px',
				'overflow': 'hidden',
				'opacity': '0'
			});

			this.handleDown = $.proxy(this.handleDown, this);
			this.handleMove = $.proxy(this.handleMove, this);
			this.handleEnd = $.proxy(this.handleEnd, this);

			this.init();

			var _this = this;

			this.$window.on('resize' + '.' + pluginName, debounce(function () {
				delay(function () { _this.update(); }, 300);
			}, 20));

			this.$document.on(this.startEvent, '#' + this.identifier + ':not(.' + this.options.disabledClass + ')', this.handleDown);

			this.$element.on('change' + '.' + pluginName, function (e, data) {
				if (data && data.origin === pluginName) {
					return;
				}

				var value = e.target.value,
					pos = _this.getPositionFromValue(value);
				_this.setPosition(pos);
			});
		}

		Plugin.prototype.init = function () {
			if (this.onInit && typeof this.onInit === 'function') {
				this.onInit();
			}
			this.update();
		};

		Plugin.prototype.attributes = function () {
			var e = this.$element;

			this.min = parseFloat(e.attr('min'));
			this.max = parseFloat(e.attr('max'));
			this.value = parseFloat(e.attr('value'));

			if (this.value > this.max) this.setValue(this.max);
			if (this.value < this.min) this.setValue(this.min);
			if (this.value > this.min && this.value > this.min) this.setValue(this.value);

			this.update();
		};

		Plugin.prototype.update = function () {
			this.handleWidth = this.$handle[0].offsetWidth;
			this.rangeWidth = this.$range[0].offsetWidth;
			this.maxHandleX = this.rangeWidth - this.handleWidth;
			this.grabX = this.handleWidth / 2;
			this.position = this.getPositionFromValue(this.value);

			if (this.$element[0].disabled) {
				this.$range.addClass(this.options.disabledClass);
			} else {
				this.$range.removeClass(this.options.disabledClass);
			}

			this.setPosition(this.position);
		};

		Plugin.prototype.update_value = function () {


			this.position = this.getPositionFromValue(this.value);

		};

		Plugin.prototype.handleDown = function (e) {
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

		Plugin.prototype.handleMove = function (e) {
			e.preventDefault();
			var posX = this.getRelativePosition(this.$range[0], e);

			this.setPosition(posX - this.grabX);
		};

		Plugin.prototype.handleEnd = function (e) {
			e.preventDefault();
			this.$document.off(this.moveEvent, this.handleMove);
			this.$document.off(this.endEvent, this.handleEnd);

			if (this.onSlideEnd && typeof this.onSlideEnd === 'function') {
				this.onSlideEnd(this.position, this.value);
			}
		};

		Plugin.prototype.cap = function (pos, min, max) {
			if (pos < min) { return min; }
			if (pos > max) { return max; }
			return pos;
		};

		Plugin.prototype.setPosition = function (pos) {
			var value, left;

			value = (this.getValueFromPosition(this.cap(pos, 0, this.maxHandleX)) / this.step) * this.step;
			left = this.getPositionFromValue(value);

			this.$fill[0].style.width = (left + this.grabX) + 'px';
			this.$handle[0].style.left = left + 'px';

			this.setValue(value);

			this.position = left;
			this.value = value;

		};

		Plugin.prototype.getPositionFromNode = function (node) {
			var i = 0;
			while (node !== null) {
				i += node.offsetLeft;
				node = node.offsetParent;
			}
			return i;
		};

		Plugin.prototype.getRelativePosition = function (node, e) {
			return (e.pageX || e.originalEvent.clientX || e.originalEvent.touches[0].clientX || e.currentPoint.x) - this.getPositionFromNode(node);
		};

		Plugin.prototype.getPositionFromValue = function (value) {
			var percentage, pos;
			percentage = (value - this.min) / (this.max - this.min);
			pos = percentage * this.maxHandleX;

			return pos;
		};

		Plugin.prototype.getValueFromPosition = function (pos) {
			var percentage, value;
			percentage = ((pos) / (this.maxHandleX || 1));
			value = this.step * Math.round((((percentage) * (this.max - this.min)) + this.min) / this.step);
			return Number((value).toFixed(2));
		};

		Plugin.prototype.setValue = function (value) {
			if (value !== this.value) {
				this.$element.val(value).trigger('change', { origin: pluginName });
			}
		};

		Plugin.prototype.destroy = function () {
			this.$document.off(this.startEvent, '#' + this.identifier, this.handleDown);
			this.$element
				.off('.' + pluginName)
				.removeAttr('style')
				.removeData('plugin_' + pluginName);

			if (this.$range && this.$range.length) {
				this.$range[0].parentNode.removeChild(this.$range[0]);
			}

			pluginInstances.splice(pluginInstances.indexOf(this.$element[0]), 1);
			if (!pluginInstances.length) {
				this.$window.off('.' + pluginName);
			}
		};

		$.fn[pluginName] = function (options) {
			return this.each(function () {
				var $this = $(this),
					data = $this.data('plugin_' + pluginName);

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

var finalo1_loan_selector = 'form#finalo1_form';
var finalo1_slider_selector = 'div.finalo1-range';
var current_calc = {};
var selected_bank;

function finalo1Calculate(e) {

	// Change relevent element's output value
	var el = jQuery(this.slider);

	var $ = jQuery,
		form = el.closest(finalo1_loan_selector),
		rates = fin_rates1,
		sliders = form.find(finalo1_slider_selector),
		principal = $('#loanamount1').val() || parseFloat(rates.loaninitial),
		term = $('#loanterm1').val() || parseFloat(rates.terminitial),
		sortby = $("input[name='sorting']:checked").val(),
		ratepay = $("input[name='ratepay1']:checked").val(),
		electric = $("input[name='electric1']:checked").val(),
		carage = $("#carage1").val(),
		row = false,
		num = 0,
		bank = [],
		total = [],
		companys = [];

	$('.finalo1_rates').empty();

	// Output principal
	amount = finalo1_doubledigit(principal, false);
	$('.finalo1-principal output').text(amount);
	$('.finalo1-principal .principal-input').val(amount);

	// Output term
	$('.finalo1-term output').text(term);

	// Loop through all banks
	for (i in rates.rates) {

		data = Object.assign({}, rates.rates[i]);

		if (parseInt(data.cartype) != electric) continue;

		if (parseInt(data.carage) != carage) continue;

		if (parseInt(data.min_term) > term) continue;
		if (parseInt(data.max_term) < term) continue;

		if (parseInt(data.min_loan) > principal) continue;
		if (parseInt(data.max_loan) < principal) continue;

		data.total = finalo1_amortisation(principal, term, data);

		companys.push(data);

	}
	function unshiftdata() {
		data = Object.assign({}, rates.rates[0]);
		data.total = finalo1_amortisation(principal, term, data);
		companys.unshift(data);
	}
	console.log(rates.shortcode_enable);
	if (rates.shortcode_enable) {
		unshiftdata();
	}

	// console.log(companys.unshift(rates.rates[0]));
	// Loop through companies
	for (i in companys) {
		company = companys[i];

		if (company.bank_link != undefined) {


			var total = company.total;

			row = '';
			// Lets build a row
			if (num == 0 && rates.shortcode_enable) {
				row += '<div class="top-deal-holder">';
				row += '<div class="top-deal-title">Top deal</div>';
			}

			row += '<div class="finalo_box">';

			row += '<div class="numbering">' + (num + 1) + '</div>';

			row += '<div class="header-row">';
			row += '<div class="company_logo mobile"><span><img src="' + company.logo + '" alt="' + company.bank_name + '"></span></div>';
			row += '<div class="company_name">' + company.bank_name + '</div>';
			row += '<div class="desktop">';
			row += '<div class="company_rating">' + company.rating + '</div>';
			row += '<div class="company_link"><a href="' + company.post + '">' + rates.reviewlabel + '</a></div>';
			row += '</div>';
			row += '</div>';

			row += '<div class="mobile">';
			row += '<div class="mobile_details">';
			if (ratepay == 'rate1') row += '<div class="company_details rate">' + rates.ratecaption + '<br><b>' + finalo_percentage(company.rate) + '%</b></div>';
			else row += '<div class="company_details payment">' + rates.monthlycaption + '<br><b>' + rates.currency + total.payment + '</b></div>';

			row += '<div>';
			row += '<div class="company_rating">' + company.rating + '</div>';
			row += '<div class="company_link"><a href="' + company.post + '">' + rates.reviewlabel + '</a></div>';
			row += '</div>';
			row += '</div>';
			row += '</div>';

			row += '<div class="toprow">';

			row += '<div class="company_logo desktop"><span><img src="' + company.logo + '" alt="' + company.bank_name + '"></span></div>';
			if (ratepay == 'rate1') row += '<div class="company_details rate desktop">' + rates.ratecaption + '<br><b>' + finalo_percentage(company.rate) + '%</b></div>';
			else row += '<div class="company_details payment desktop">' + rates.monthlycaption + '<br><b>' + rates.currency + total.payment + '</b></div>';

			row += '<div class="holder">';
			row += '<div class="compare-checkbox"><label for="' + company.bank_name + num + '"><input type="checkbox" id="' + company.bank_name + num + '"  value="' + company.id + '" name="' + company.bank_name + num + '"><span class="chackbox-label">' + rates.comparelabel + '</span></label></div>';

			row += '<div class="company_apply"><a href= "' + company.bank_link + '">' + rates.applylabel + '</a></div>';
			row += '</div>';
			row += '</div>';

			row += '</div>';

			if (num == 0 && rates.shortcode_enable) {
				row += '</div">';
			}

			$('.finalo1_rates').append(row);
			num++;
		}



	}


	//Bank card

	bank_card = '';

	bank_card += '<div class="finalo_box">';

	bank_card += '<div class="numbering">' + (num + 1) + '</div>';

	bank_card += '<div class="header-row">';
	bank_card += '<div class="company_logo mobile"><span><img src="' + company.logo + '" alt="' + company.bank_name + '"></span></div>';
	bank_card += '<div class="company_name">' + company.bank_name + '</div>';
	bank_card += '<div class="desktop">';
	bank_card += '<div class="company_rating">' + company.rating + '</div>';
	bank_card += '<div class="company_link"><a href="' + company.post + '">' + rates.reviewlabel + '</a></div>';
	bank_card += '</div>';
	bank_card += '<div class="description">Direct online aanvragen via Bankshopper</div>';
	bank_card += '</div>';

	bank_card += '<div class="mobile">';
	bank_card += '<div class="mobile_details">';
	if (ratepay == 'rate1') bank_card += '<div class="company_details rate">' + rates.ratecaption + '<br><b>' + finalo_percentage(company.rate) + '%</b></div>';
	else bank_card += '<div class="company_details payment">' + rates.monthlycaption + '<br><b>' + rates.currency + total.payment + '</b></div>';

	bank_card += '<div>';
	bank_card += '<div class="company_rating">' + company.rating + '</div>';
	bank_card += '<div class="company_link"><a href="' + company.post + '">' + rates.reviewlabel + '</a></div>';
	bank_card += '</div>';
	bank_card += '</div>';
	bank_card += '</div>';

	bank_card += '<div class="toprow">';

	bank_card += '<div class="company_logo desktop"><span><img src="' + company.logo + '" alt="' + company.bank_name + '"></span></div>';
	if (ratepay == 'rate1') bank_card += '<div class="company_details rate desktop">' + rates.ratecaption + '<br><b>' + finalo_percentage(company.rate) + '%</b></div>';
	else bank_card += '<div class="company_details payment desktop">' + rates.monthlycaption + '<br><b>' + rates.currency + total.payment + '</b></div>';

	bank_card += '<div class="holder">';
	bank_card += '<div class="compare-checkbox"><label for="' + company.bank_name + num + '"><input type="checkbox" id="' + company.bank_name + num + '"  value="' + company.id + '" name="' + company.bank_name + num + '"><span class="chackbox-label">' + rates.comparelabel + '</span></label></div>';

	bank_card += '<div class="company_apply desktop"><a href= "' + company.bank_link + '">' + rates.applylabel + '</a></div>';
	bank_card += '</div>';
	bank_card += '</div>';

	bank_card += '<div class="details-block">';
	bank_card += '<div class="top-block">';
	bank_card += '<div class="text">Direct online aanvragen via Bankshopper</div>';
	bank_card += '<div class="company_apply mobile"><a href= "' + company.bank_link + '">' + rates.applylabel + '</a></div>';
	bank_card += '<button type="button" class="js-more-details-btn more-btn">Meer details</button>';
	bank_card += '<button type="button" class="js-less-details-btn more-btn less">Minder details</button>';
	bank_card += '</div>';

	bank_card += '<div class="content-block">';
	bank_card += '<div class="table-title">Overzicht</div>';

	bank_card += '<table>';
	bank_card += '<tr>';
	bank_card += '<td>Online simuleren</td>';
	bank_card += '<td><svg width="16" height="14" viewBox="0 0 16 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 7L6.5 11.5L14 2.5" stroke="#0F8A56" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg></td>';
	bank_card += '<td>€1500,-</td>';
	bank_card += '</tr>';

	bank_card += '<tr>';
	bank_card += '<td>Online simuleren</td>';
	bank_card += '<td><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 8.16634L2.52852 12.2497C2.36122 12.4025 2.14829 12.4788 1.88973 12.4788C1.63118 12.4788 1.41825 12.4025 1.25095 12.2497C1.08365 12.0969 1 11.9025 1 11.6663C1 11.4302 1.08365 11.2358 1.25095 11.083L5.72243 6.99967L1.25095 2.91634C1.08365 2.76356 1 2.56912 1 2.33301C1 2.0969 1.08365 1.90245 1.25095 1.74967C1.41825 1.5969 1.63118 1.52051 1.88973 1.52051C2.14829 1.52051 2.36122 1.5969 2.52852 1.74967L7 5.83301L11.4715 1.74967C11.6388 1.5969 11.8517 1.52051 12.1103 1.52051C12.3688 1.52051 12.5817 1.5969 12.749 1.74967C12.9163 1.90245 13 2.0969 13 2.33301C13 2.56912 12.9163 2.76356 12.749 2.91634L8.27757 6.99967L12.749 11.083C12.9163 11.2358 13 11.4302 13 11.6663C13 11.9025 12.9163 12.0969 12.749 12.2497C12.5817 12.4025 12.3688 12.4788 12.1103 12.4788C11.8517 12.4788 11.6388 12.4025 11.4715 12.2497L7 8.16634Z" fill="#DF2A4A" stroke="#DF2A4A" stroke-width="1.5"/></svg></td>';
	bank_card += '<td></td>';
	bank_card += '</tr>';

	bank_card += '<tr>';
	bank_card += '<td>Online simuleren</td>';
	bank_card += '<td><svg width="16" height="14" viewBox="0 0 16 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 7L6.5 11.5L14 2.5" stroke="#0F8A56" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg></td>';
	bank_card += '<td></td>';
	bank_card += '</tr>';

	bank_card += '<tr>';
	bank_card += '<td>Online simuleren</td>';
	bank_card += '<td><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 8.16634L2.52852 12.2497C2.36122 12.4025 2.14829 12.4788 1.88973 12.4788C1.63118 12.4788 1.41825 12.4025 1.25095 12.2497C1.08365 12.0969 1 11.9025 1 11.6663C1 11.4302 1.08365 11.2358 1.25095 11.083L5.72243 6.99967L1.25095 2.91634C1.08365 2.76356 1 2.56912 1 2.33301C1 2.0969 1.08365 1.90245 1.25095 1.74967C1.41825 1.5969 1.63118 1.52051 1.88973 1.52051C2.14829 1.52051 2.36122 1.5969 2.52852 1.74967L7 5.83301L11.4715 1.74967C11.6388 1.5969 11.8517 1.52051 12.1103 1.52051C12.3688 1.52051 12.5817 1.5969 12.749 1.74967C12.9163 1.90245 13 2.0969 13 2.33301C13 2.56912 12.9163 2.76356 12.749 2.91634L8.27757 6.99967L12.749 11.083C12.9163 11.2358 13 11.4302 13 11.6663C13 11.9025 12.9163 12.0969 12.749 12.2497C12.5817 12.4025 12.3688 12.4788 12.1103 12.4788C11.8517 12.4788 11.6388 12.4025 11.4715 12.2497L7 8.16634Z" fill="#DF2A4A" stroke="#DF2A4A" stroke-width="1.5"/></svg></td>';
	bank_card += '</tr>';
	bank_card += '</table>';

	bank_card += '<div class="table-title">Overzicht</div>';

	bank_card += '<table>';
	bank_card += '<tr>';
	bank_card += '<td>Online simuleren</td>';
	bank_card += '<td>Online simuleren</td>';

	bank_card += '<tr>';
	bank_card += '<td>Online simuleren</td>';
	bank_card += '<td>Online simuleren</td>';
	bank_card += '</tr>';

	bank_card += '<tr>';
	bank_card += '<td>Online simuleren</td>';
	bank_card += '<td>Online simuleren</td>';
	bank_card += '</tr>';

	bank_card += '<tr>';
	bank_card += '<td>Online simuleren</td>';
	bank_card += '<td>Online simuleren</td>';
	bank_card += '</tr>';
	bank_card += '</table>';

	bank_card += '<div class="bottom-block">';
	bank_card += '<button type="button" class="js-less-details-btn more-btn">Minder details</button>';
	bank_card += '<div class="company_apply"><a href= "' + company.bank_link + '">' + rates.applylabel + '</a></div>';
	bank_card += '</div>';
	bank_card += '</div>';
	bank_card += '</div>';

	bank_card += '</div>';

	$('.finalo1_rates').append(bank_card);




	// Show/Hide Filters
	if (num == 0) {
		$('.no-offers').show();
	} else {
		$('.no-offers').hide();

	}
}

function finalo1_amortisation(principal, term, row) {
	var P = principal;
	var Q = term;
	var A = row.rate;
	var J = A * .01 / 12;
	var R = (J * P) / (1 - Math.pow(1 + J, -Q)) || 0;
	var T = R * term;
	var total = [];

	var X = finalo1_doubledigit(R, true) || 0;

	return { 'payment': X };
}

function finalo1_doubledigit(num, float) {

	decimals = float ? 2 : 0;

	var num = parseFloat(num).toFixed(decimals);

	return num.replace('.', ',').replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.');

}

function finalo_percentage(num) {

	return num.replace('.', ',').replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.');

}

jQuery(document).ready(function ($) {

	/* Select all relevant loan slider forms */
	$(finalo1_loan_selector).each(function () {

		/* Initialize sliders */
		var sliders = $(this).find('[data-finalo1]'), x = $(this);

		sliders.change(finalo1Calculate);
		sliders.finalo1({ polyfill: false });

		x.find('.circle-control').click(function () {
			var holder = $(this).closest('.finalo-range'),
				range = holder.find('input'),
				newVal = parseFloat(range.val()),
				step = parseFloat(range.attr('step')),
				min = parseFloat(range.attr('min')),
				max = parseFloat(range.attr('max'));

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

		$('.ratepay1').change(function () {
			finalo1Calculate();
		});

		$('#cartypeselector').change(function () {
			finalo1Calculate();
		});

		$('#carage1').change(finalo1Calculate);

		finalo1Calculate();

	});

});