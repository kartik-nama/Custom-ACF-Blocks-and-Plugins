jQuery(document).ready(function ($) {


	/* Variables */
	var p = $("#participants").val();
	var row = $(".participantRow.hide");
	var rowValue = $(".participantRow.show");
	console.log(row, rowValue);
	

	$("#selected_category").on('click', function (event) {
		event.preventDefault();		
		const selectedValue = $('.category_selection').val();
		const urlParams = new URLSearchParams(window.location.search);// "Finalo Current setting page"
		const pageParam = urlParams.get('page');
		const finaloPage =  pageParam.replace("/settings.php", "_setting"); // "finaloN_setting"
		var formData = {
			selected_category:selectedValue,
			finalo_page:finaloPage,
			action:'setting_page_option'
		}
		jQuery.ajax({
			type: "post",
			dataType: "json",
			url: bankList.ajaxurl,
			data: formData,
			success: function (response) {
				console.log(response)

			}
		});
		
	});

	$("#apply_category").on('click', function (event) {
		event.preventDefault();		
		const selectedValue = $('.category_selection').val();
		const urlParams = new URLSearchParams(window.location.search);// "Finalo Current setting page"
		const pageParam = urlParams.get('page');
		const finaloPage =  pageParam.replace("/settings.php", ""); // "finaloN_setting"
		var formData = {
			selected_category:selectedValue,
			finalo_page:finaloPage,
			update_action:'apply',
			action:'bank_term_update_selection'
		}
		jQuery.ajax({
			type: "post",
			dataType: "json",
			url: bankList.ajaxurl,
			data: formData,
			success: function (response) {
				console.log(response)

			}
		});
		
	});

	$("#remove_category").on('click', function (event) {
		event.preventDefault();		
		const selectedValue = $('.category_selection').val();
		const urlParams = new URLSearchParams(window.location.search);// "Finalo Current setting page"
		const pageParam = urlParams.get('page');
		const finaloPage =  pageParam.replace("/settings.php", ""); // "finaloN_setting"
		var formData = {
			selected_category:selectedValue,
			finalo_page:finaloPage,
			update_action:'remove',
			action:'bank_term_update_selection'
		}
		jQuery.ajax({
			type: "post",
			dataType: "json",
			url: bankList.ajaxurl,
			data: formData,
			success: function (response) {
				console.log(response)

			}
		});
		
	});

	
	if (row.length!==0) {

		rowValue.each(function (index, element) {
			add_select(element, true);
		});
		/* Functions */
		function getP() {
			p = $("#participants").val();
		}

		function addRow() {
			return row.clone(true, true).appendTo("#participantTable");

		}

		function removeRow(button) {
			button.closest("div.participantRow").remove();
		}
		/* Doc ready */
		$(".add").on('click', function () {
			getP();


			if ($("#participantTable div.participantRow").length < 17) {
				var addRowData = addRow();
				var i = Number(p) + 1;
				$("#participants").val(i);
			}



			$(this).closest("div.participantRow").appendTo("#participantTable");

			addRowData.removeClass('hide');
			addRowData.addClass('show');
			add_select(addRowData);
			if ($("#participantTable div.participantRow").length === 3) {
				$(".remove").hide();
			} else {
				$(".remove").show();
			}
		});
		$(".remove").on('click', function () {
			getP();
			if ($("#participantTable div.participantRow").length === 3) {
				//alert("Can't remove row.");
				$(".remove").hide();
			} else if ($("#participantTable div.participantRow").length - 1 == 3) {
				$(".remove").hide();
				removeRow($(this));
				var i = Number(p) - 1;
				$("#participants").val(i);
			} else {
				removeRow($(this));
				var i = Number(p) - 1;
				$("#participants").val(i);
			}
		});
		$("#participants").change(function () {
			var i = 0;
			p = $("#participants").val();
			var rowCount = $("#participantTable div.participantRow").length - 2;
			if (p > rowCount) {
				for (i = rowCount; i < p; i += 1) {
					addRow();
				}
				$("#participantTable #addButtonRow").appendTo("#participantTable");
			} else if (p < rowCount) {
			}
		});

		function add_select(element, onloading = false) {
			$(element).find(".finalo_bank_data_hide").addClass('finalo_bank_data');
			$(element).find(".finalo_bank_data").removeClass('finalo_bank_data_hide');

			$(element).find(".finalo_data_categories_hide").addClass('finalo_data_categories');
			$(element).find(".finalo_data_categories").removeClass('finalo_data_categories_hide');

			$(element).find(".finalo_data_product_hide").addClass('finalo_product_data');
			$(element).find(".finalo_product_data").removeClass('finalo_data_product_hide');
			const finaloBankData = $(element).find('.finalo_bank_data');
			const finaloCategorieskData = $(element).find('.finalo_data_categories');

			$(element).find('.finalo_bank_data').select2({
				data: JSON.parse(bankList.setting_data),
				dropdownAutoWidth: true,


			})


			var data = bankList.post_term_list.map((data) => {
				return {
					id: data.term_id,
					text: data.name
				}
			});

			$(element).find('.finalo_data_categories').select2({
				data: data,
				dropdownAutoWidth: true
			});
			if (onloading) {
				finaloBankData.val(finaloBankData.data('value')); // Select the option with a value of 'US'
				finaloBankData.trigger('change');

				finaloCategorieskData.val(finaloCategorieskData.data('value'));
				finaloCategorieskData.trigger('change');
				const finaloProductData = $(element).find('.finalo_product_data');

				var formData = {
					category: finaloCategorieskData.val(),
					bank: $(element).find('.finalo_bank_data').val(),
					action: 'bank_list_by_category',
				}
				//	console.log(data, $(this).val(), formData);

				jQuery.ajax({
					type: "post",
					dataType: "json",
					url: bankList.ajaxurl,
					data: formData,
					success: function (response) {
						$(element).find(".hide").addClass('show');
						$(element).find(".show").removeClass('hide');
						if ($(element).find('.finalo_product_data').hasClass("select2-hidden-accessible")) {
							$(element).find('.finalo_product_data').data('select2').destroy();
							//$(element).find('.finalo_product_data').select2('destroy');
							$(element).find('.finalo_product_data').children().remove();

						}
						var dataproduct = [];
						if (response.data.product.length !== 0) {
							dataproduct = response.data.product.map((data) => {
								return {
									id: parseInt(data.id),
									text: data.product_name
								}
							});
						}

						$(element).find('.finalo_product_data').select2({
							data: dataproduct,
							dropdownAutoWidth: true,
							allowClear: true,
						});
						finaloProductData.val(finaloProductData.data('value'));
						finaloProductData.trigger('change');



					}
				});

			}
			$(element).find(".finalo_data_categories").on('change', function () {

				var formData = {
					category: $(this).val(),
					bank: $(element).find('.finalo_bank_data').val(),
					action: 'bank_list_by_category',
				}
				//	console.log(data, $(this).val(), formData);

				jQuery.ajax({
					type: "post",
					dataType: "json",
					url: bankList.ajaxurl,
					data: formData,
					success: function (response) {
						$(element).find(".hide").addClass('show');
						$(element).find(".show").removeClass('hide');
						if ($(element).find('.finalo_product_data').hasClass("select2-hidden-accessible")) {
							$(element).find('.finalo_product_data').data('select2').destroy();
							//$(element).find('.finalo_product_data').select2('destroy');
							$(element).find('.finalo_product_data').children().remove();

						}
						var dataproduct = [];
						if (response.data.product.length !== 0) {
							dataproduct = response.data.product.map((data) => {
								return {
									id: parseInt(data.id),
									text: data.product_name
								}
							});
						}

						$(element).find('.finalo_product_data').select2({
							data: dataproduct,
							dropdownAutoWidth: true,
							allowClear: true,
						});



					}
				});

			});
		}

		$("#submitButton .submit").on('click', function () {
			console.log($('div#participantTable .participantRow.show'));
			var finaloArray = [];
			$('div#participantTable .participantRow.show').each(function (index, element) {
				if ($(element).find(".finalo_product_data").val() !== "Select Product" && $(element).find(".finalo_product_data").val() !== "") {
					console.log($(element).find(".finalo_product_data").val());
					var finaloData = {
						bank: $(element).find(".finalo_bank_data").val(),
						category: $(element).find(".finalo_data_categories").val(),
						product: $(element).find(".finalo_product_data").val()
					}

					finaloArray.push(finaloData);
				}


			});

			const postDataForTopDeal = {
				post_id: wp.media.view.settings.post.id,
				post_top_deal: finaloArray,
				action: 'bank_top_deal'

			};
			console.log(postDataForTopDeal);
			jQuery.ajax({
				type: "post",
				dataType: "json",
				url: bankList.ajaxurl,
				data: postDataForTopDeal,
				success: function (response) {
					console.log(response);
				}
			});
		});

		$('.finalo_bank_default_bank').select2({
			data: JSON.parse(bankList.setting_data),
			dropdownAutoWidth: true,
			allowClear: true,
		});


		$(".finalo_bank_default_bank").on('change', function () {

			var formData = {
				post_id: wp.media.view.settings.post.id,
				bank: $(this).val(),
				action: 'bank_list_default_bank',
			}
			//	console.log(data, $(this).val(), formData);

			jQuery.ajax({
				type: "post",
				dataType: "json",
				url: bankList.ajaxurl,
				data: formData,
				success: function (response) {
					console.log(response)

				}
			});
		});
	}
});