<?php

class MGProvider{
    public $name;
    public $logo_url;
    public $description_nl;
    public $description_fr;
    public $offer_nl;
    public $offer_fr;
    public $email;
    public $website_url;
    public $list_items_nl;
    public $list_items_fr;
    public $current_account;
    public $maximum_quotity;
    public $safe_buffer_after_deductions;
    public $domiciliation_of_income;
    public $same_interest;
    public $home_insurance;
    public $debt_balance_insurance;
    public $file_costs;
    public $accept_full_con;
    public $accept_temp_con;
    public $accept_aliment;
    public $accept_selfempl;
    public $top_bank;
    public $best_reviewed;
    public $most_chosen;
    public $configurations;
    public $id;

    public function __construct(
        $name,
        $logo_url,
        $description_nl,
        $description_fr,
        $offer_nl,
        $offer_fr,
        $email,
        $website_url,
        $list_items_nl,
        $list_items_fr,
        $current_account,
        $maximum_quotity,
        $safe_buffer_after_deductions,
        $domiciliation_of_income,
        $same_interest,
        $home_insurance,
        $debt_balance_insurance,
        $file_costs,
        $accept_full_con,
        $accept_temp_con,
        $accept_aliment,
        $accept_selfempl,
        $top_bank,
        $best_reviewed,
        $most_chosen,
        $configurations,
        $id = null
    ){
        $this->id = $id;
        $this->name = $name;
        $this->logo_url = $logo_url;
        $this->description_nl = $description_nl;
        $this->description_fr = $description_fr;
        $this->offer_nl = $offer_nl;
        $this->offer_fr = $offer_fr;
        $this->email = $email;
        $this->website_url = $website_url;
        $this->list_items_nl = $list_items_nl;
        $this->list_items_fr = $list_items_fr;
        $this->current_account = $current_account;
        $this->maximum_quotity = $maximum_quotity;
        $this->safe_buffer_after_deductions = $safe_buffer_after_deductions;
        $this->domiciliation_of_income = $domiciliation_of_income;
        $this->same_interest = $same_interest;
        $this->home_insurance = $home_insurance;
        $this->debt_balance_insurance = $debt_balance_insurance;
        $this->file_costs = $file_costs;
        $this->accept_full_con = $accept_full_con;
        $this->accept_temp_con = $accept_temp_con;
        $this->accept_aliment = $accept_aliment;
        $this->accept_selfempl = $accept_selfempl;
        $this->top_bank = $top_bank;
        $this->best_reviewed = $best_reviewed;
        $this->most_chosen = $most_chosen;
        $this->configurations = $configurations;
    }

    public static function by_name($name){
        global $wpdb;
        $row = $wpdb->get_row($wpdb->prepare("
            SELECT *
              FROM ".$wpdb->prefix."mortgage_providers
             WHERE name = %s 
        ", $name));

        if($row !== NULL){
            return new MGProvider(
                $row->name,
                $row->logo_url,
                $row->description_nl,
                $row->description_fr,
                $row->offer_nl,
                $row->offer_fr,
                $row->email,
                $row->website_url,
                $row->list_items_nl,
                $row->list_items_fr,
                $row->current_account,
                $row->maximum_quotity,
                $row->safe_buffer_after_deductions,
                $row->domiciliation_of_income,
                $row->same_interest,
                $row->home_insurance,
                $row->debt_balance_insurance,
                $row->file_costs,
                $row->accept_full_con,
                $row->accept_temp_con,
                $row->accept_aliment,
                $row->accept_selfempl,
                $row->top_bank,
                $row->best_reviewed,
                $row->most_chosen,
                $row->configurations,
                $row->id
            );
        }
        return NULL;
    }

    public static function all($args = null){
        $exclude_configurations = false;
        if(is_array($args)){
            if(isset($args['exclude_configurations']) && $args['exclude_configurations']){
                $exclude_configurations = true;
            }
        }

        global $wpdb;
        $rows = $wpdb->get_results("
            SELECT *
              FROM ".$wpdb->prefix."mortgage_providers
            ORDER BY name ASC  
        ");
        $providers = [];
        foreach($rows as $row){
            $providers[] = new MGProvider(
                $row->name,
                $row->logo_url,
                $row->description_nl,
                $row->description_fr,
                $row->offer_nl,
                $row->offer_fr,
                $row->email,
                $row->website_url,
                $row->list_items_nl,
                $row->list_items_fr,
                (bool)$row->current_account,
                $row->maximum_quotity,
                (bool)$row->safe_buffer_after_deductions,
                (bool)$row->domiciliation_of_income,
                (bool)$row->same_interest,
                (bool)$row->home_insurance,
                (bool)$row->debt_balance_insurance,
                $row->file_costs,
                (bool)$row->accept_full_con,
                (bool)$row->accept_temp_con,
                (bool)$row->accept_aliment,
                (bool)$row->accept_selfempl,
                (bool)$row->top_bank,
                (bool)$row->best_reviewed,
                (bool)$row->most_chosen,
                ($exclude_configurations ? [] : MGConfiguration::by_provider_id($row->id)),
                $row->id
            );
        }
        return $providers;
    }

    public static function by_id($id, $exclude_configurations = false){
        $provider = static::by_ids([$id], $exclude_configurations);
        if(count($provider) > 0){
            return $provider[0];
        }
        return NULL;
    }

    public static function by_ids($ids, $exclude_configurations = false){
        global $wpdb;
        $ids = implode(', ', $ids);

        $rows = $wpdb->get_results($wpdb->prepare("
            SELECT *
              FROM ".$wpdb->prefix."mortgage_providers
             WHERE id IN (%s)
        ", $ids));

        $providers = [];
        foreach($rows as $row){
            $providers[] = new MGProvider(
                $row->name,
                $row->logo_url,
                $row->description_nl,
                $row->description_fr,
                $row->offer_nl,
                $row->offer_fr,
                $row->email,
                $row->website_url,
                $row->list_items_nl,
                $row->list_items_fr,
                $row->current_account,
                $row->maximum_quotity,
                $row->safe_buffer_after_deductions,
                $row->domiciliation_of_income,
                $row->same_interest,
                $row->home_insurance,
                $row->debt_balance_insurance,
                $row->file_costs,
                $row->accept_full_con,
                $row->accept_temp_con,
                $row->accept_aliment,
                $row->accept_selfempl,
                $row->top_bank,
                $row->best_reviewed,
                $row->most_chosen,
                (!$exclude_configurations ? MGConfiguration::by_provider_id($row->id) : []),
                $row->id
            );
        }
        return $providers;
    }

    public function save(){
        global $wpdb;
        if($this->id !== NULL){
            $wpdb->update($wpdb->prefix.'mortgage_providers', [
                'name' =>                                   $this->name,
                'logo_url' =>                               $this->logo_url,
                'description_nl' =>                         $this->description_nl,
                'description_fr' =>                         $this->description_fr,
                'offer_nl' =>                               $this->offer_nl,
                'offer_fr' =>                               $this->offer_fr,
                'email' =>                                  $this->email,
                'website_url' =>                            $this->website_url,
                'list_items_nl' =>                          $this->list_items_nl,
                'list_items_fr' =>                          $this->list_items_fr,
                'current_account' =>                        $this->current_account,
                'maximum_quotity' =>                        $this->maximum_quotity,
                'safe_buffer_after_deductions' =>           $this->safe_buffer_after_deductions,
                'domiciliation_of_income' =>                $this->domiciliation_of_income,
                'same_interest' =>                          $this->same_interest,
                'home_insurance' =>                         $this->home_insurance,
                'debt_balance_insurance' =>                 $this->debt_balance_insurance,
                'file_costs' =>                             $this->file_costs,
                'accept_full_con' =>                        $this->accept_full_con,
                'accept_temp_con' =>                        $this->accept_temp_con,
                'accept_aliment' =>                         $this->accept_aliment,
                'accept_selfempl' =>                        $this->accept_selfempl,
                'top_bank' =>                               $this->top_bank,
                'best_reviewed' =>                          $this->best_reviewed,
                'most_chosen' =>                            $this->most_chosen
            ], [
                'id' => $this->id
            ]);
        }else{
            $wpdb->insert($wpdb->prefix.'mortgage_providers', [
                'name' =>                                   $this->name,
                'logo_url' =>                               $this->logo_url,
                'description_nl' =>                         $this->description_nl,
                'description_fr' =>                         $this->description_fr,
                'offer_nl' =>                               $this->offer_nl,
                'offer_fr' =>                               $this->offer_fr,
                'email' =>                                  $this->email,
                'website_url' =>                            $this->website_url,
                'list_items_nl' =>                          $this->list_items_nl,
                'list_items_fr' =>                          $this->list_items_fr,
                'current_account' =>                        $this->current_account,
                'maximum_quotity' =>                        $this->maximum_quotity,
                'safe_buffer_after_deductions' =>           $this->safe_buffer_after_deductions,
                'domiciliation_of_income' =>                $this->domiciliation_of_income,
                'same_interest' =>                          $this->same_interest,
                'home_insurance' =>                         $this->home_insurance,
                'debt_balance_insurance' =>                 $this->debt_balance_insurance,
                'file_costs' =>                             $this->file_costs,
                'accept_full_con' =>                        $this->accept_full_con,
                'accept_temp_con' =>                        $this->accept_temp_con,
                'accept_aliment' =>                         $this->accept_aliment,
                'accept_selfempl' =>                        $this->accept_selfempl,
                'top_bank' =>                               $this->top_bank,
                'best_reviewed' =>                          $this->best_reviewed,
                'most_chosen' =>                            $this->most_chosen
            ]);
            $this->id = $wpdb->insert_id;
        }
    }

    public function get_configuration_count(){
        global $wpdb;
        $row = $wpdb->get_row("
            SELECT count(*) as amount
              FROM ".$wpdb->prefix."mortgage_provider_configurations
            WHERE mortgage_provider_id = ".$this->id."
        ");

        if($row){
            return $row->amount;
        }
        return 0;
    }

    public static function delete($id){
        global $wpdb;
        $wpdb->query($wpdb->prepare("
            DELETE 
              FROM ".$wpdb->prefix."mortgage_providers
             WHERE id = %d 
        ", $id));
    }
}

class MGConfiguration{
    public $id = null;
    public $formula;
    public $duration_start;
    public $duration_end;
    public $interest_rate;
    public $year_1;
    public $year_2;
    public $year_3;
    public $year_4;
    public $year_5;
    public $year_6;
    public $year_7;
    public $year_8;
    public $year_9;
    public $year_10;
    public $year_11;
    public $year_12;
    public $year_13;
    public $year_14;
    public $year_15;
    public $year_16;
    public $year_17;
    public $year_18;
    public $year_19;
    public $year_20;
    public $year_21;
    public $year_22;
    public $year_23;
    public $year_24;
    public $year_25;
    public $year_26;
    public $year_27;
    public $year_28;
    public $year_29;
    public $year_30;
    public $mortgage_provider_id;

    private $_cache;

    public function __construct(
        $id,
        $formula,
        $duration_start,
        $duration_end,
        $interest_rate,
        $year_1,
        $year_2,
        $year_3,
        $year_4,
        $year_5,
        $year_6,
        $year_7,
        $year_8,
        $year_9,
        $year_10,
        $year_11,
        $year_12,
        $year_13,
        $year_14,
        $year_15,
        $year_16,
        $year_17,
        $year_18,
        $year_19,
        $year_20,
        $year_21,
        $year_22,
        $year_23,
        $year_24,
        $year_25,
        $year_26,
        $year_27,
        $year_28,
        $year_29,
        $year_30,
        $mortgage_provider_id
    ){
        $this->id = $id;
        $this->formula = $formula;
        $this->duration_start = $duration_start;
        $this->duration_end = $duration_end;
        $this->interest_rate = $interest_rate;
        $this->year_1 = $year_1;
        $this->year_2 = $year_2;
        $this->year_3 = $year_3;
        $this->year_4 = $year_4;
        $this->year_5 = $year_5;
        $this->year_6 = $year_6;
        $this->year_7 = $year_7;
        $this->year_8 = $year_8;
        $this->year_9 = $year_9;
        $this->year_10 = $year_10;
        $this->year_11 = $year_11;
        $this->year_12 = $year_12;
        $this->year_13 = $year_13;
        $this->year_14 = $year_14;
        $this->year_15 = $year_15;
        $this->year_16 = $year_16;
        $this->year_17 = $year_17;
        $this->year_18 = $year_18;
        $this->year_19 = $year_19;
        $this->year_20 = $year_20;
        $this->year_21 = $year_21;
        $this->year_22 = $year_22;
        $this->year_23 = $year_23;
        $this->year_24 = $year_24;
        $this->year_25 = $year_25;
        $this->year_26 = $year_26;
        $this->year_27 = $year_27;
        $this->year_28 = $year_28;
        $this->year_29 = $year_29;
        $this->year_30 = $year_30;
        $this->mortgage_provider_id = $mortgage_provider_id;
    }

    public static function by_provider_id($id){
        global $wpdb;

        $rows = $wpdb->get_results($wpdb->prepare("
            SELECT *
              FROM ".$wpdb->prefix."mortgage_provider_configurations
             WHERE mortgage_provider_id = (%d)
        ", $id));

        $configurations = [];
        foreach($rows as $row){
            $configurations[] = new MGConfiguration(
                $row->id,
                $row->formula,
                $row->duration_start,
                $row->duration_end,
                $row->interest_rate,
                $row->year_1,
                $row->year_2,
                $row->year_3,
                $row->year_4,
                $row->year_5,
                $row->year_6,
                $row->year_7,
                $row->year_8,
                $row->year_9,
                $row->year_10,
                $row->year_11,
                $row->year_12,
                $row->year_13,
                $row->year_14,
                $row->year_15,
                $row->year_16,
                $row->year_17,
                $row->year_18,
                $row->year_19,
                $row->year_20,
                $row->year_21,
                $row->year_22,
                $row->year_23,
                $row->year_24,
                $row->year_25,
                $row->year_26,
                $row->year_27,
                $row->year_28,
                $row->year_29,
                $row->year_30,
                $row->mortgage_provider_id
            );
        }
        return $configurations;
    }

    public static function by_ids($ids){
        $results = [];
        foreach($ids as $id){
            $results[] = static::by_id($id);
        }
        return $results;
    }

    public static function by_id($id){
        global $wpdb;

        $row = $wpdb->get_row($wpdb->prepare("
            SELECT *
              FROM ".$wpdb->prefix."mortgage_provider_configurations
             WHERE id = (%d)
        ", $id));

        if($row){
            return new MGConfiguration(
                $row->id,
                $row->formula,
                $row->duration_start,
                $row->duration_end,
                $row->interest_rate,
                $row->year_1,
                $row->year_2,
                $row->year_3,
                $row->year_4,
                $row->year_5,
                $row->year_6,
                $row->year_7,
                $row->year_8,
                $row->year_9,
                $row->year_10,
                $row->year_11,
                $row->year_12,
                $row->year_13,
                $row->year_14,
                $row->year_15,
                $row->year_16,
                $row->year_17,
                $row->year_18,
                $row->year_19,
                $row->year_20,
                $row->year_21,
                $row->year_22,
                $row->year_23,
                $row->year_24,
                $row->year_25,
                $row->year_26,
                $row->year_27,
                $row->year_28,
                $row->year_29,
                $row->year_30,
                $row->mortgage_provider_id
            );
        }
        return null;
    }

    public static function all(){
        global $wpdb;

        $rows = $wpdb->get_results("
            SELECT *
              FROM ".$wpdb->prefix."mortgage_provider_configurations
        ");

        $configurations = [];
        foreach($rows as $row){
            $configurations[] = new MGConfiguration(
                $row->id,
                $row->formula,
                $row->duration_start,
                $row->duration_end,
                $row->interest_rate,
                $row->year_1,
                $row->year_2,
                $row->year_3,
                $row->year_4,
                $row->year_5,
                $row->year_6,
                $row->year_7,
                $row->year_8,
                $row->year_9,
                $row->year_10,
                $row->year_11,
                $row->year_12,
                $row->year_13,
                $row->year_14,
                $row->year_15,
                $row->year_16,
                $row->year_17,
                $row->year_18,
                $row->year_19,
                $row->year_20,
                $row->year_21,
                $row->year_22,
                $row->year_23,
                $row->year_24,
                $row->year_25,
                $row->year_26,
                $row->year_27,
                $row->year_28,
                $row->year_29,
                $row->year_30,
                $row->mortgage_provider_id
            );
        }
        return $configurations;
    }

    public function delete(){
        global $wpdb;
        $wpdb->query($wpdb->prepare("
            DELETE 
              FROM ".$wpdb->prefix."mortgage_provider_configurations
             WHERE id = %d 
        ", $this->id));
    }

    public function delete_by_provider_id($id){
        global $wpdb;
        $wpdb->query($wpdb->prepare("
            DELETE 
              FROM ".$wpdb->prefix."mortgage_provider_configurations
             WHERE mortgage_provider_id = %d 
        ", $id));
    }

    public static function insert($confs){
        global $wpdb;
        foreach($confs as $c) {
            $wpdb->insert($wpdb->prefix . 'mortgage_provider_configurations', [
                'formula' => $c->formula,
                'duration_start' => $c->duration_start,
                'duration_end' => $c->duration_end,
                'interest_rate' => $c->interest_rate,
                'year_1' => $c->year_1,
                'year_2' => $c->year_2,
                'year_3' => $c->year_3,
                'year_4' => $c->year_4,
                'year_5' => $c->year_5,
                'year_6' => $c->year_6,
                'year_7' => $c->year_7,
                'year_8' => $c->year_8,
                'year_9' => $c->year_9,
                'year_10' => $c->year_10,
                'year_11' => $c->year_11,
                'year_12' => $c->year_12,
                'year_13' => $c->year_13,
                'year_14' => $c->year_14,
                'year_15' => $c->year_15,
                'year_16' => $c->year_16,
                'year_17' => $c->year_17,
                'year_18' => $c->year_18,
                'year_19' => $c->year_19,
                'year_20' => $c->year_20,
                'year_21' => $c->year_21,
                'year_22' => $c->year_22,
                'year_23' => $c->year_23,
                'year_24' => $c->year_24,
                'year_25' => $c->year_25,
                'year_26' => $c->year_26,
                'year_27' => $c->year_27,
                'year_28' => $c->year_28,
                'year_29' => $c->year_29,
                'year_30' => $c->year_30,
                'mortgage_provider_id' => $c->mortgage_provider_id
            ]);
        }
    }

    public function calculate($amount, $duration){
        if(isset($this->_cache['calc'])){
            return $this->_cache['calc'];
        }

        $original_amount = $amount;

        $monthly_interest = ($this->{'year_' . $duration} / 100) / 12;

        $monthly_redeem = ($monthly_interest / (1 - (pow((1 + $monthly_interest), (-1 * $duration * 12))))) * $original_amount;

        $this->_cache['calc'] = [
            'total_interest' => ($duration * 12 * $monthly_redeem) - $original_amount,
            'monthly_redeem' => $monthly_redeem,
            'total_redeem' => $monthly_redeem * $duration * 12,
            'loan_amount' => $original_amount,
            'interest_rate' => $this->{'year_' . $duration},
            'duration' => $duration
        ];

        return $this->_cache['calc'];

    }

    public function get_bank(){
        return MGProvider::by_id($this->mortgage_provider_id);
    }
}
