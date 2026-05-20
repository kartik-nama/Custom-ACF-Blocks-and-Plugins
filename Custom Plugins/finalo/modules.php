<?php

// Amount Slider
function finalo_principal_slider($settings, $n)
{

	$loan_initial = $settings['loanmin'] + $settings['loanstep'] * 50;

	$output = '<div class="finalo-range finalo' . $n . '-principal">
	<div class="finalo_slider_output">';
	$output .= '<div class="output-pad"><span class="finalo-down circle-control"></span><span class="output-number"><label for="loanamount">' . $settings['loanlabel'] . '</label> <span class="d-none">' . $settings['currency'] . '<output>' . $loan_initial . '</output></span></span><span class="finalo-up circle-control"></span></div>';
	$output .= '</div>
	<div class="principal-input-holder">
		<span class="input-label">' . $settings['currency'] . '</span>
		<input type="number" class="form-control principal-input" value="' . $loan_initial . '">
	</div>
	<input type="range" class="loan_amount" name="loanamount" id="loanamount' . $n . '" min="' . $settings['loanmin'] . '" max="' . $settings['loanmax'] . '" value="' . $loan_initial . '" step="' . $settings['loanstep'] . '" data-finalo' . $n . '>
	<div class="finaloslider-range-labels">
		<span class="range-label min">' . $settings['currency'] . ' ' . $settings['loanmin'] . '</span>
		<span class="range-label max">' . $settings['currency'] . ' ' . $settings['loanmax'] . '</span>
	</div>
	</div>';

	return $output;
}

// Term Slider
function finalo_term_slider($settings, $n)
{

	$output = '<div class="finalo-range finalo' . $n . '-term">
	<div class="finalo_slider_output">';
	$output .= '<div class="output-pad"><span class="finalo-down circle-control"></span><span class="output-number"><label for="loanterm">' . $settings['termlabel'] . '</label> <output>' . $settings['termmin'] . '</output> ' . $settings['monthslabel'] . '<span class="finalo-up circle-control"></span></div>';
	$output .= '</div>
	<input type="range" class="loan_term" name="loanterm" id="loanterm' . $n . '" min="' . $settings['termmin'] . '" max="' . $settings['termmax'] . '" value="' . $settings['termmin'] . '" step="' . $settings['termstep'] . '" data-finalo' . $n . '>
	</div>';

	return $output;
}

function finalo_sorting($settings, $n)
{

	$output = '<div class="sortinglabel">' . $settings['sortinglabel'] . '</div>';

	$i = 0;
	$output .= '<div class="selectordiv">
	<select id="sorting' . $n . '" class="minimal" name="sorting' . $n . '">';
	$d = explode(",", $settings['sortingoptions']);
	foreach ($d as $item) {
		$output .= '<option value="' .  $i . '">' .  $item . '</option>' . "\r\t";
		$i++;
	}
	$output .= '</select></div>';

	return $output;
}



// Sorting
function finalo_sortingx($settings)
{

	$sorting = explode(',', $settings['sorting']);
	$sort = array('payment', 'rating', 'company');

	$d = explode(",", $settings['sortingoptions']);

	$output = '<div class="sorting" id="sortby">';

	$selected = ' checked="checked"';

	if ($settings['sortbylabel']) $output .= '<div class="filterslabel">' . $settings['sortbylabel'] . '</div>';
	foreach ($sorting as $item) {
		if ($settings['sort' . $sort[$item] . 'label']) $output .= '<input type="radio" class="filterlabel" name="sorting" value="' . $sort[$item] . '" id="' . md5($item) . '"' . $selected . '><label for="' . md5($item) . '"><span></span>' . $settings['sort' . $sort[$item] . 'label'] . '</label>';
		$selected = false;
	}
	$output .= '</div>';

	return $output;
}

// Selector
function finalo_selector($settings, $n)
{

	$output = '<div class="ratepaylabel">' . $settings['ratepaylabel'] . '</div>';

	$output = '<div class="finaloselector" id="ratepayselector">';

	$output .= '<input type="radio" name="ratepay' . $n . '" class="ratepay' . $n . '" value="payment' . $n . '" id="' . md5('payment' . $n) . '" checked><label for="' . md5('payment' . $n) . '">Maandbedrag</label>';
	$output .= '<input type="radio" name="ratepay' . $n . '" class="ratepay' . $n . '" value="rate' . $n . '" id="' . md5('rate' . $n) . '" ><label for="' . md5('rate' . $n) . '">Rente</label>';

	$output .= '</div>';

	return $output;
}

// Selector
function finalo_yesno($settings, $n)
{

	$output = '<div class="holder"><div class="ratepaylabel">' . $settings['newlabel'] . '</div>';

	$output .= '<div class="finaloselector" id="newselector">';

	$output .= '<input type="radio" name="new' . $n . '" class="new' . $n . '" value="1" id="' . md5('nja' . $n) . '" checked="checked"><label for="' . md5('nja' . $n) . '">' . $settings['jalabel'] . '</label>';
	$output .= '<input type="radio" name="new' . $n . '" class="new' . $n . '" value="0" id="' . md5('nnee' . $n) . '"><label for="' . md5('nnee' . $n) . '">' . $settings['neelabel'] . '</label>';

	$output .= '</div></div>';

	$output .= '<div class="holder"><div class="ratepaylabel">' . $settings['electriclabel'] . '</div>';

	$output .= '<div class="finaloselector" id="electricselector">';

	$output .= '<input type="radio" name="electric' . $n . '" class="electric' . $n . '" value="1" id="' . md5('eja' . $n) . '" checked="checked"><label for="' . md5('eja' . $n) . '">' . $settings['jalabel'] . '</label>';
	$output .= '<input type="radio" name="electric' . $n . '" class="electric' . $n . '" value="0" id="' . md5('enee' . $n) . '"><label for="' . md5('enee' . $n) . '">' . $settings['neelabel'] . '</label>';

	$output .= '</div></div>';


	return $output;
}

// Selector
function finalo_cartype($settings, $n)
{

	$output = '<div class="holder"><div class="cartypelabel">' . $settings['cartypelabel'] . '</div>';

	$output .= '<div class="finaloselector" id="cartypeselector">';

	$output .= '<input type="radio" name="electric' . $n . '" class="electric' . $n . '" value="1" id="' . md5('eja' . $n) . '" checked="checked"><label for="' . md5('eja' . $n) . '">' . $settings['jalabel'] . '</label>';
	$output .= '<input type="radio" name="electric' . $n . '" class="electric' . $n . '" value="0" id="' . md5('enee' . $n) . '"><label for="' . md5('enee' . $n) . '">' . $settings['neelabel'] . '</label>';

	$output .= '</div></div>';

	return $output;
}

function finalo_carage($settings, $n)
{

	$output = '<div class="holder"><div class="caragelabel">' . $settings['caragelabel'] . '</div>';

	$i = 0;
	$output .= '<div class="selectordiv">
	<select id="carage' . $n . '" class="minimal" name="carage' . $n . '">';
	$d = explode(",", $settings['ageoptions']);
	foreach ($d as $item) {
		$output .= '<option value="' .  $i . '">' .  $item . '</option>' . "\r\t";
		$i++;
	}
	$output .= '</select></div></div>';

	return $output;
}

function finalo_pension($settings, $n)
{

	$output = '<div class="holder"><div class="pensionlabel">' . $settings['pensionlabel'] . '</div>';

	$i = 0;
	$output .= '<div class="selectordiv">
	<select id="pension' . $n . '" class="minimal" name="pension' . $n . '">';
	$d = explode(",", $settings['pensionoptions']);
	foreach ($d as $item) {
		$output .= '<option value="' .  $i . '">' .  $item . '</option>' . "\r\t";
		$i++;
	}
	$output .= '</select></div></div>';

	return $output;
}


// Filters
function finalo_filters($settings, $n)
{

	$featurelabels = explode(',', $settings['filters']);

	$output = '<div class="filters">';
	$output .= '<div class="filterboxlabel">Show filters</div>';
	$output .= '<div class="filterbox">';

	$output .= '<div class="filterslabel">' . $settings['filterlabel'] . '</div>';

	for ($i = 1; $i <= 5; $i++) {
		if ($featurelabels[$i - 1]) $output .= '<label class="finalo_filter">' . $featurelabels[$i - 1] . '
		<input type="checkbox" class="filterlabel" name="filter' . $i . '" id="filter' . $i . '"><span class="checkmark"></span>
		</label>';
	}
	$output .= '</div>'; // Filter box
	$output .= '</div>'; // Filters

	return $output;
}

// Rating stars
function finalo_stars($n, $max)
{
	if ($n > $max) $n = $max;
	$newString = '<div class="rating"><span class="rating-value">' . $n . '</span>';
	for ($i = 1; $i <= floor($n); $i++) {
		$newString .= '<svg viewBox="0 0 576 512">
		<path fill=#18BA9B d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 7.9 32.7L137.8 329 113.2 474.7c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/>
		</svg>';
	}
	
	if (is_double($max-$n)) {
		$newString .= '<svg width="26" height="24" viewBox="0 0 26 24" fill="none" xmlns="http://www.w3.org/2000/svg">
		<path d="M23.8385 8.03953L16.9774 7.04062L13.9113 0.834844C13.6357 0.280312 13.098 0 12.5604 0C12.026 0 11.4921 0.276562 11.2155 0.834844L8.14849 7.04016L1.28693 8.03813C0.0564587 8.21625 -0.436666 9.72984 0.455365 10.597L5.41896 15.4252L4.24427 22.2445C4.0774 23.2186 4.85505 24 5.72599 24C5.95708 24 6.19474 23.9452 6.42302 23.8242L12.5613 20.6048L18.6991 23.8252C18.9269 23.9447 19.1641 23.9991 19.3943 23.9991C20.2661 23.9991 21.0452 23.2205 20.8783 22.2459L19.7051 15.4261L24.6696 10.5989C25.5621 9.73172 25.069 8.21766 23.8385 8.03953ZM18.1319 13.8145L17.2826 14.6405L17.4832 15.8067L18.3982 21.1247L13.6108 18.6127L12.5618 18.0623L12.5632 3.19406L14.9552 8.03578L15.4793 9.09656L16.6516 9.26719L22.0061 10.0467L18.1319 13.8145Z" fill="#18BA9B"/>
		</svg>';
	}
	for ($i = 1; $i <= floor($max - $n); $i++) {
		$newString .= '<svg width="27" height="24" viewBox="0 0 27 24" fill="none" xmlns="http://www.w3.org/2000/svg">
		<path d="M24.7542 8.03917L17.9058 7.04073L14.8448 0.834481C14.2964 -0.271769 12.7073 -0.285832 12.1542 0.834481L9.09328 7.04073L2.24485 8.03917C1.01672 8.21729 0.524534 9.73136 1.41516 10.5985L6.36985 15.4267L5.19797 22.247C4.98703 23.4798 6.28547 24.4032 7.37297 23.8267L13.4995 20.6064L19.6261 23.8267C20.7136 24.3985 22.012 23.4798 21.8011 22.247L20.6292 15.4267L25.5839 10.5985C26.4745 9.73136 25.9823 8.21729 24.7542 8.03917ZM18.2152 14.6392L19.3261 21.1267L13.4995 18.0657L7.67297 21.1267L8.78391 14.6392L4.06828 10.0454L10.5839 9.09854L13.4995 3.19229L16.4152 9.09854L22.9308 10.0454L18.2152 14.6392Z" fill="#18BA9B"/>
		</svg>';
	}

	$newString .= '</div>';

	return $newString;
}

// Thousands separator
function finalo_separations($num, $rates)
{

	if ($rates == 'none')	return $num;
	if ($rates == 'space')	return number_format($num, 0, '.', ' ');
	if ($rates == 'comma')	return number_format($num, 0, '.', ',');
	if ($rates == 'dot')	return number_format($num, 0, ',', '.');
}
