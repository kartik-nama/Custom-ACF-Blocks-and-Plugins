<?php
function import_json_cats()
{
	$arr = json_decode(file_get_contents(DIR . '/topcompare-pensioen-sparen.json'));
	global $wpdb;
	$errors = [];
	foreach ($arr->results as $row) {
		$res = $wpdb->update(
			'wp_finalo12_data',
			array(
				'features' => json_encode($row->features),
			),
			array('product_name' => trim($row->name)),
			array(
				'%s',
			),
			array('%s')
		);
		if (!$res) {
			$errors[] = $row->name;
		}
	}
	var_dump($errors);
}

function finalo1_amortisation($principal, $term, $rate)
{
	$J   = $rate * 0.01 / 12;
	$R   = ($J * $principal) / (1 - pow(1 + $J, -$term));
	return number_format($R, 2, ',', '.');
}

function get_compare_data_1()
{
	$compare_data = [];
	if (!empty($_COOKIE['finalo_compare_list'])) {
		$finalo_compare_list = stripslashes($_COOKIE['finalo_compare_list']);
		$jsonString = trim($finalo_compare_list, '"');

		$arrayOfObjects = json_decode($jsonString, true);

		$index = array_search('1', array_column($arrayOfObjects, 'id'));

		if ($index === false) {
			return $compare_data;
		}
		$compare_arr =	$arrayOfObjects[$index]['data'];

		$data = finalo1_get_stored_data();
		$compare_data = array_filter($data, function ($el) use ($compare_arr) {
			return in_array($el['id'], $compare_arr);
		});


		if ($compare_data) {
			$settings   = finalo_get_stored_general();
			$fields = finalo1_data_fields();
			$banks      = finalo_get_stored_banks();
			$common_fields = ['min_loan', 'max_loan', 'min_term', 'max_term', 'rate',];
			$specification_fields = array_intersect($common_fields, $fields);
			$path = plugins_url('/finalo/images/');
			$termmin = 120;
			$loanmin = 1000000;
			foreach ($compare_data as $row) {
				if ($row['min_loan'] < $loanmin) {
					$loanmin = $row['min_loan'];
				}
				if ($row['min_term'] < $termmin) {
					$termmin = $row['min_term'];
				}
			}
			$loan_initial = $loanmin + $settings['loanstep'] * 50;
			foreach ($compare_data as &$row) {
				$row['post'] = get_permalink($row['link']);
				$row['rating'] = finalo_stars($row['rating'], 5);
				$row['total'] = finalo1_amortisation($loan_initial, $termmin, $row['rate']);
				foreach ($banks as $bank) {
					if ($bank['key'] == $row['bank_id']) {
						$image   = $path . $bank['key'] . '.png';
						$row['logo'] = $image;
						$row['bank_name'] = $bank['bank_name'];
						$row['bank_link'] = $bank['link'];
						break;
					}
				}
			}
		}
	}
	return array_reverse($compare_data);
}

function get_compare_data_12()
{
	$compare_data = [];

	if (!empty($_COOKIE['finalo_compare_list'])) {
		$finalo_compare_list = stripslashes($_COOKIE['finalo_compare_list']);
		$jsonString = trim($finalo_compare_list, '"');

		$arrayOfObjects = json_decode($jsonString, true);

		$index = array_search('12', array_column($arrayOfObjects, 'id'));


		if ($index === false) {
			return $compare_data;
		}

		$compare_arr =	$arrayOfObjects[$index]['data'];
		$data = finalo12_get_stored_data();
		$compare_data = array_filter($data, function ($el) use ($compare_arr) {
			return in_array($el['id'], $compare_arr);
		});

		if ($compare_data) {
			$banks      = finalo_get_stored_banks();
			$path = plugins_url('/finalo/images/');
			foreach ($compare_data as &$row) {
				foreach ($banks as $bank) {
					if ($bank['key'] == $row['bank_id']) {
						$image   = $path . $bank['key'] . '.png';
						$row['logo'] = $image;
						$row['bank_name'] = $bank['bank_name'];
						$row['bank_link'] = $bank['link'];
						break;
					}
				}
			}
		}
	}

	return array_reverse($compare_data);
}
// $index = array_search('13', array_column(json_decode($_COOKIE['finalo_compare_list']), 'id'));


function get_compare_data_13()
{
	$compare_data = [];

	if (!empty($_COOKIE['finalo_compare_list'])) {
		$finalo_compare_list = stripslashes($_COOKIE['finalo_compare_list']);
		$jsonString = trim($finalo_compare_list, '"');

		$arrayOfObjects = json_decode($jsonString, true);

		$index = array_search('13', array_column($arrayOfObjects, 'id'));
		if ($index === false) {
			return $compare_data;
		}
		$compare_arr =	$arrayOfObjects[$index]['data'];
		$data = finalo13_get_stored_data();
		$compare_data = array_filter($data, function ($el) use ($compare_arr) {
			return in_array($el['id'], $compare_arr);
		});

		if ($compare_data) {
			$banks      = finalo_get_stored_banks();
			$path = plugins_url('/finalo/images/');
			foreach ($compare_data as &$row) {
				foreach ($banks as $bank) {
					if ($bank['key'] == $row['bank_id']) {
						$image   = $path . $bank['key'] . '.png';
						$row['logo'] = $image;
						$row['bank_name'] = $bank['bank_name'];
						$row['bank_link'] = $bank['link'];
						break;
					}
				}
			}
		}
	}

	return array_reverse($compare_data);
}

function get_compare_data_8()
{
	$compare_data = [];

	if (!empty($_COOKIE['finalo_compare_list'])) {
		$finalo_compare_list = stripslashes($_COOKIE['finalo_compare_list']);
		$jsonString = trim($finalo_compare_list, '"');

		$arrayOfObjects = json_decode($jsonString, true);

		$index = array_search('8', array_column($arrayOfObjects, 'id'));

		if ($index === false) {
			return $compare_data;
		}
		$compare_arr =	$arrayOfObjects[$index]['data'];

		$data = finalo8_get_stored_data();
		$compare_data = array_filter($data, function ($el) use ($compare_arr) {
			return in_array($el['id'], $compare_arr);
		});

		if ($compare_data) {
			$banks      = finalo_get_stored_banks();
			$path = plugins_url('/finalo/images/');
			foreach ($compare_data as &$row) {
				foreach ($banks as $bank) {
					if ($bank['key'] == $row['bank_id']) {
						$image   = $path . $bank['key'] . '.png';
						$row['logo'] = $image;
						$row['bank_name'] = $bank['bank_name'];
						$row['bank_link'] = $bank['link'];
						break;
					}
				}
			}
		}
	}

	return array_reverse($compare_data);
}
function get_compare_data_11()
{
	$compare_data = [];

	if (!empty($_COOKIE['finalo_compare_list'])) {
		$finalo_compare_list = stripslashes($_COOKIE['finalo_compare_list']);
		$jsonString = trim($finalo_compare_list, '"');

		$arrayOfObjects = json_decode($jsonString, true);

		$index = array_search('11', array_column($arrayOfObjects, 'id'));

		if ($index === false) {
			return $compare_data;
		}

		$compare_arr =	$arrayOfObjects[$index]['data'];
		$data = finalo11_get_stored_data();
		$compare_data = array_filter($data, function ($el) use ($compare_arr) {
			return in_array($el['id'], $compare_arr);
		});

		if ($compare_data) {
			$banks      = finalo_get_stored_banks();
			$path = plugins_url('/finalo/images/');
			foreach ($compare_data as &$row) {
				foreach ($banks as $bank) {
					if ($bank['key'] == $row['bank_id']) {
						$image   = $path . $bank['key'] . '.png';
						$row['logo'] = $image;
						$row['bank_name'] = $bank['bank_name'];
						$row['bank_link'] = $bank['link'];
						break;
					}
				}
			}
		}
	}

	return array_reverse($compare_data);
}
function get_compare_data_10()
{
	$compare_data = [];

	if (!empty($_COOKIE['finalo_compare_list'])) {
		$finalo_compare_list = stripslashes($_COOKIE['finalo_compare_list']);
		$jsonString = trim($finalo_compare_list, '"');

		$arrayOfObjects = json_decode($jsonString, true);

		$index = array_search('10', array_column($arrayOfObjects, 'id'));

		if ($index === false) {
			return $compare_data;
		}
		$compare_arr =	$arrayOfObjects[$index]['data'];
		$data = finalo10_get_stored_data();
		$compare_data = array_filter($data, function ($el) use ($compare_arr) {
			return in_array($el['id'], $compare_arr);
		});

		if ($compare_data) {
			$banks      = finalo_get_stored_banks();
			$path = plugins_url('/finalo/images/');
			foreach ($compare_data as &$row) {
				foreach ($banks as $bank) {
					if ($bank['key'] == $row['bank_id']) {
						$image   = $path . $bank['key'] . '.png';
						$row['logo'] = $image;
						$row['bank_name'] = $bank['bank_name'];
						$row['bank_link'] = $bank['link'];
						break;
					}
				}
			}
		}
	}

	return array_reverse($compare_data);
}
function get_compare_data_14()
{
	$compare_data = [];

	if (!empty($_COOKIE['finalo_compare_list'])) {
		$finalo_compare_list = stripslashes($_COOKIE['finalo_compare_list']);
		$jsonString = trim($finalo_compare_list, '"');

		$arrayOfObjects = json_decode($jsonString, true);

		$index = array_search('14', array_column($arrayOfObjects, 'id'));

		if ($index === false) {
			return $compare_data;
		}
		$compare_arr =	$arrayOfObjects[$index]['data'];
		$data = finalo14_get_stored_data();
		$compare_data = array_filter($data, function ($el) use ($compare_arr) {
			return in_array($el['id'], $compare_arr);
		});

		if ($compare_data) {
			$banks      = finalo_get_stored_banks();
			$path = plugins_url('/finalo/images/');
			foreach ($compare_data as &$row) {
				foreach ($banks as $bank) {
					if ($bank['key'] == $row['bank_id']) {
						$image   = $path . $bank['key'] . '.png';
						$row['logo'] = $image;
						$row['bank_name'] = $bank['bank_name'];
						$row['bank_link'] = $bank['link'];
						break;
					}
				}
			}
		}
	}

	return array_reverse($compare_data);
}
function get_compare_data_15()
{
	$compare_data = [];

	if (!empty($_COOKIE['finalo_compare_list'])) {
		$finalo_compare_list = stripslashes($_COOKIE['finalo_compare_list']);
		$jsonString = trim($finalo_compare_list, '"');

		$arrayOfObjects = json_decode($jsonString, true);

		$index = array_search('15', array_column($arrayOfObjects, 'id'));

		if ($index === false) {
			return $compare_data;
		}
		$compare_arr =	$arrayOfObjects[$index]['data'];
		$data = finalo15_get_stored_data();
		$compare_data = array_filter($data, function ($el) use ($compare_arr) {
			return in_array($el['id'], $compare_arr);
		});

		if ($compare_data) {
			$banks      = finalo_get_stored_banks();
			$path = plugins_url('/finalo/images/');
			foreach ($compare_data as &$row) {
				foreach ($banks as $bank) {
					if ($bank['key'] == $row['bank_id']) {
						$image   = $path . $bank['key'] . '.png';
						$row['logo'] = $image;
						$row['bank_name'] = $bank['bank_name'];
						$row['bank_link'] = $bank['link'];
						break;
					}
				}
			}
		}
	}

	return array_reverse($compare_data);
}
function get_compare_data_16()
{
	$compare_data = [];

	if (!empty($_COOKIE['finalo_compare_list'])) {
		$finalo_compare_list = stripslashes($_COOKIE['finalo_compare_list']);
		$jsonString = trim($finalo_compare_list, '"');

		$arrayOfObjects = json_decode($jsonString, true);

		$index = array_search('16', array_column($arrayOfObjects, 'id'));

		if ($index === false) {
			return $compare_data;
		}
		$compare_arr =	$arrayOfObjects[$index]['data'];
		$data = finalo16_get_stored_data();
		$compare_data = array_filter($data, function ($el) use ($compare_arr) {
			return in_array($el['id'], $compare_arr);
		});

		if ($compare_data) {
			$banks      = finalo_get_stored_banks();
			$path = plugins_url('/finalo/images/');
			foreach ($compare_data as &$row) {
				foreach ($banks as $bank) {
					if ($bank['key'] == $row['bank_id']) {
						$image   = $path . $bank['key'] . '.png';
						$row['logo'] = $image;
						$row['bank_name'] = $bank['bank_name'];
						$row['bank_link'] = $bank['link'];
						break;
					}
				}
			}
		}
	}

	return array_reverse($compare_data);
}
function get_compare_data_2()
{
	$compare_data = [];

	if (!empty($_COOKIE['finalo_compare_list'])) {
		$finalo_compare_list = stripslashes($_COOKIE['finalo_compare_list']);
		$jsonString = trim($finalo_compare_list, '"');

		$arrayOfObjects = json_decode($jsonString, true);

		$index = array_search('2', array_column($arrayOfObjects, 'id'));

		if ($index === false) {
			return $compare_data;
		}
		$compare_arr =	$arrayOfObjects[$index]['data'];
		$data = finalo2_get_stored_data();
		$compare_data = array_filter($data, function ($el) use ($compare_arr) {
			return in_array($el['id'], $compare_arr);
		});

		if ($compare_data) {
			$banks      = finalo_get_stored_banks();
			$path = plugins_url('/finalo/images/');
			foreach ($compare_data as &$row) {
				foreach ($banks as $bank) {
					if ($bank['key'] == $row['bank_id']) {
						$image   = $path . $bank['key'] . '.png';
						$row['logo'] = $image;
						$row['bank_name'] = $bank['bank_name'];
						$row['bank_link'] = $bank['link'];
						break;
					}
				}
			}
		}
	}

	return array_reverse($compare_data);
}
function get_compare_data_3()
{
	$compare_data = [];

	if (!empty($_COOKIE['finalo_compare_list'])) {
		$finalo_compare_list = stripslashes($_COOKIE['finalo_compare_list']);
		$jsonString = trim($finalo_compare_list, '"');

		$arrayOfObjects = json_decode($jsonString, true);

		$index = array_search('3', array_column($arrayOfObjects, 'id'));

		$compare_arr =	$arrayOfObjects[$index]['data'];
		$data = finalo3_get_stored_data();
		$compare_data = array_filter($data, function ($el) use ($compare_arr) {
			return in_array($el['id'], $compare_arr);
		});

		if ($compare_data) {
			$banks      = finalo_get_stored_banks();
			$path = plugins_url('/finalo/images/');
			foreach ($compare_data as &$row) {
				foreach ($banks as $bank) {
					if ($bank['key'] == $row['bank_id']) {
						$image   = $path . $bank['key'] . '.png';
						$row['logo'] = $image;
						$row['bank_name'] = $bank['bank_name'];
						$row['bank_link'] = $bank['link'];
						break;
					}
				}
			}
		}
	}

	return array_reverse($compare_data);
}
function get_compare_data_4()
{
	$compare_data = [];

	if (!empty($_COOKIE['finalo_compare_list'])) {
		$finalo_compare_list = stripslashes($_COOKIE['finalo_compare_list']);
		$jsonString = trim($finalo_compare_list, '"');

		$arrayOfObjects = json_decode($jsonString, true);

		$index = array_search('4', array_column($arrayOfObjects, 'id'));

		if ($index === false) {
			return $compare_data;
		}
		$compare_arr =	$arrayOfObjects[$index]['data'];
		$data = finalo4_get_stored_data();
		$compare_data = array_filter($data, function ($el) use ($compare_arr) {
			return in_array($el['id'], $compare_arr);
		});

		if ($compare_data) {
			$banks      = finalo_get_stored_banks();
			$path = plugins_url('/finalo/images/');
			foreach ($compare_data as &$row) {
				foreach ($banks as $bank) {
					if ($bank['key'] == $row['bank_id']) {
						$image   = $path . $bank['key'] . '.png';
						$row['logo'] = $image;
						$row['bank_name'] = $bank['bank_name'];
						$row['bank_link'] = $bank['link'];
						break;
					}
				}
			}
		}
	}

	return array_reverse($compare_data);
}
function get_compare_data_5()
{
	$compare_data = [];

	if (!empty($_COOKIE['finalo_compare_list'])) {
		$finalo_compare_list = stripslashes($_COOKIE['finalo_compare_list']);
		$jsonString = trim($finalo_compare_list, '"');

		$arrayOfObjects = json_decode($jsonString, true);

		$index = array_search('5', array_column($arrayOfObjects, 'id'));

		if ($index === false) {
			return $compare_data;
		}
		$compare_arr =	$arrayOfObjects[$index]['data'];
		$data = finalo5_get_stored_data();
		$compare_data = array_filter($data, function ($el) use ($compare_arr) {
			return in_array($el['id'], $compare_arr);
		});

		if ($compare_data) {
			$banks      = finalo_get_stored_banks();
			$path = plugins_url('/finalo/images/');
			foreach ($compare_data as &$row) {
				foreach ($banks as $bank) {
					if ($bank['key'] == $row['bank_id']) {
						$image   = $path . $bank['key'] . '.png';
						$row['logo'] = $image;
						$row['bank_name'] = $bank['bank_name'];
						$row['bank_link'] = $bank['link'];
						break;
					}
				}
			}
		}
	}

	return array_reverse($compare_data);
}
function get_compare_data_6()
{
	$compare_data = [];

	if (!empty($_COOKIE['finalo_compare_list'])) {
		$finalo_compare_list = stripslashes($_COOKIE['finalo_compare_list']);
		$jsonString = trim($finalo_compare_list, '"');

		$arrayOfObjects = json_decode($jsonString, true);

		$index = array_search('6', array_column($arrayOfObjects, 'id'));

		if ($index === false) {
			return $compare_data;
		}
		$compare_arr =	$arrayOfObjects[$index]['data'];
		$data = finalo6_get_stored_data();
		$compare_data = array_filter($data, function ($el) use ($compare_arr) {
			return in_array($el['id'], $compare_arr);
		});

		if ($compare_data) {
			$banks      = finalo_get_stored_banks();
			$path = plugins_url('/finalo/images/');
			foreach ($compare_data as &$row) {
				foreach ($banks as $bank) {
					if ($bank['key'] == $row['bank_id']) {
						$image   = $path . $bank['key'] . '.png';
						$row['rating'] = finalo_stars($row['rating'], 5);
						$row['logo'] = $image;
						$row['bank_name'] = $bank['bank_name'];
						$row['bank_link'] = $bank['link'];
						break;
					}
				}
			}
		}
	}

	return array_reverse($compare_data);
}
function get_compare_data_7()
{
	$compare_data = [];
	if (!empty($_COOKIE['finalo_compare_list'])) {
		$finalo_compare_list = stripslashes($_COOKIE['finalo_compare_list']);
		$jsonString = trim($finalo_compare_list, '"');
		$arrayOfObjects = json_decode($jsonString, true);
		$index = array_search('7', array_column($arrayOfObjects, 'id'));

		if ($index === false) {
			return $compare_data;
		}

		$compare_arr =	$arrayOfObjects[$index]['data'];

		$data = finalo7_get_stored_data();
		$compare_data = array_filter($data, function ($el) use ($compare_arr) {
			return in_array($el['id'], $compare_arr);
		});

		if ($compare_data) {
			$banks      = finalo_get_stored_banks();
			$path = plugins_url('/finalo/images/');
			foreach ($compare_data as &$row) {
				foreach ($banks as $bank) {
					if ($bank['key'] == $row['bank_id']) {
						$image   = $path . $bank['key'] . '.png';
						$row['rating'] = finalo_stars($row['rating'], 5);
						$row['logo'] = $image;
						$row['bank_name'] = $bank['bank_name'];
						$row['bank_link'] = $bank['link'];
						break;
					}
				}
			}
		}
	}
	return array_reverse($compare_data);
}
function get_compare_data_9()
{
	$compare_data = [];

	if (!empty($_COOKIE['finalo_compare_list'])) {
		$finalo_compare_list = stripslashes($_COOKIE['finalo_compare_list']);
		$jsonString = trim($finalo_compare_list, '"');

		$arrayOfObjects = json_decode($jsonString, true);

		$index = array_search('9', array_column($arrayOfObjects, 'id'));

		if ($index === false) {
			return $compare_data;
		}
		$compare_arr =	$arrayOfObjects[$index]['data'];
		$data = finalo9_get_stored_data();
		$compare_data = array_filter($data, function ($el) use ($compare_arr) {
			return in_array($el['id'], $compare_arr);
		});

		if ($compare_data) {
			$banks      = finalo_get_stored_banks();
			$path = plugins_url('/finalo/images/');
			foreach ($compare_data as &$row) {
				foreach ($banks as $bank) {
					if ($bank['key'] == $row['bank_id']) {
						$image   = $path . $bank['key'] . '.png';
						$row['rating'] = finalo_stars($row['rating'], 5);
						$row['logo'] = $image;
						$row['bank_name'] = $bank['bank_name'];
						$row['bank_link'] = $bank['link'];
						break;
					}
				}
			}
		}
	}

	return array_reverse($compare_data);
}
