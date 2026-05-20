<?php

class MGSubmission{

	const BR_LIMIT = 3;

	private
		$wpdb,
		$id,
		$plugin_dir,
		$attachment_path,
		$tbl_name = 'mortgage_providers_submissions',
		$db_submission_data = [],
		$db_mortage_field_names = [],
		$counter = 0;

	public
		$hash,
		$post,
    $textdomain = 'bankshopper';

	public function __construct($post = null)
	{
    global $wpdb;

		$this->current_date = explode('-', date('Y-n-d'));
		$this->wpdb = $wpdb;
		$this->post = $post;
		$this->tbl_name = $this->wpdb->prefix . $this->tbl_name;
		$this->plugin_dir = plugin_dir_path(__DIR__);
		$this->providers_tbl = $this->wpdb->prefix . 'mortgage_providers';
  }

  function get_ip() {
    foreach (array('HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR') as $key) {
      if (array_key_exists($key, $_SERVER) === true) {
        foreach (array_map('trim', explode(',', $_SERVER[$key])) as $ip) {
          if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
            return $ip;
          }
        }
      }
    }
  }

  public function getById($id) {
    global $wpdb;
  
    $result = $wpdb->get_row( "SELECT * FROM " . $this->tbl_name . " WHERE id=" . $id );
    return $result;
  }

  public function getAll() {
    global $wpdb;

    $rows = $wpdb->get_results( "SELECT * FROM " . $this->tbl_name . " ORDER BY date_submitted DESC" );
    return $rows;
  }

  public function save($data, $confs) {
    global $wpdb;
    
    $banks = implode(', ', array_map(function($item){
      return $item->get_bank()->name;
    }, $confs));

    $wpdb->insert( $this->tbl_name, array(
      'lang' => ICL_LANGUAGE_CODE,
      'fname' => filter_var($data->step1->first_name, FILTER_SANITIZE_STRING),
      'lname' => filter_var($data->step1->last_name, FILTER_SANITIZE_STRING),
      'email' => filter_var($data->step1->email, FILTER_SANITIZE_EMAIL),
      'phone' => filter_var($data->step1->phone, FILTER_SANITIZE_STRING),
      'street' => filter_var($data->step1->street, FILTER_SANITIZE_STRING),
      'house_number' => filter_var($data->step1->house_number, FILTER_SANITIZE_STRING),
      'zipcode' => filter_var($data->step1->zipcode, FILTER_SANITIZE_STRING),
      'city' => filter_var($data->step1->city, FILTER_SANITIZE_STRING),
      'availability' => filter_var($data->step1->availability, FILTER_SANITIZE_STRING),
      'comments' => filter_var($data->step1->comments, FILTER_SANITIZE_STRING),
      'banks' => filter_var($banks, FILTER_SANITIZE_STRING),
      'json' => json_encode( array(
        'step2' => $data->step2,
        'step3' => $data->step3,
      )),
      'ip' => filter_var($this->get_ip(), FILTER_SANITIZE_STRING),
    ), array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' ) );
  }
}