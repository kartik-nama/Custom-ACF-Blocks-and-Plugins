<?php

class BRReview{

    public $id, $title, $comment, $author, $customer_service_sc, $tools_and_advices_sc, $rates_sc, $investment_options_sc, $product_condition_sc, $provider_id;

    public function __construct($title, $comment, $author, $customer_service_sc, 
        $tools_and_advices_sc, $rates_sc, $investment_options_sc, 
        $product_condition_sc, $provider_id, $id = NULL
    ){
        $this->id = $id;
        $this->title = $title;
        $this->comment = $comment;
        $this->author = $author;
        $this->customer_service_sc = $customer_service_sc;
        $this->tools_and_advices_sc = $tools_and_advices_sc;
        $this->rates_sc = $rates_sc;
        $this->investment_options_sc = $investment_options_sc;
        $this->product_condition_sc = $product_condition_sc;
        $this->provider_id = $provider_id;        
    }

    public static function all(){
        global $wpdb;

        $rows = $wpdb->get_results("
            SELECT *
              FROM ".$wpdb->prefix."broker_provider_reviews
        ");

        return static::rows_to_reviews($rows);
    }

    public static function by_id($id){
        global $wpdb;
        
        $row = $wpdb->get_row($wpdb->prepare("
            SELECT *
              FROM ".$wpdb->prefix."broker_provider_reviews
             WHERE id = %d
        ", $id));
        
        if($row !== NULL){
            return static::row_to_review($row);
        }
        return NULL;
    }  
    
    private static function row_to_review($row){
        return new BRReview(
            $row->title,
            $row->comment,
            $row->author,
            $row->customer_service_sc,
            $row->tools_and_advices_sc,
            $row->rates_sc,
            $row->investment_options_sc,
            $row->product_condition_sc,
            $row->provider_id,
            $row->id
        );
    }
    
    private static function rows_to_reviews($rows){
        $reviews = [];
        foreach($rows as $row){
            $reviews[] = static::row_to_review($row);
        }
        return $reviews;
    }
    
    public static function by_provider_id($provider_id){
        global $wpdb;
        
        $rows = $wpdb->get_results($wpdb->prepare("
            SELECT *
              FROM ".$wpdb->prefix."broker_provider_reviews
             WHERE broker_provider_id = %d 
        ", $provider_id));

        return static::rows_to_reviews($rows);
    }
    
    public static function get_ratings($reviews, $keys = [
        'customer_service_sc', 
        'tools_and_advices_sc', 
        'rates_sc', 
        'investment_options_sc', 
        'product_condition_sc']
    ){
        $_keys = [];
        foreach($keys as $k){
            $_keys[$k] = 0;
        }
        $_keys['overall'] = 0; 
        
        foreach($reviews as $review){
            if(in_array('customer_service_sc', $keys)){
                $_keys['customer_service_sc'] += $review->customer_service_sc;
                $_keys['overall'] += $review->customer_service_sc;
            }
            if(in_array('tools_and_advices_sc', $keys)){
                $_keys['tools_and_advices_sc'] += $review->tools_and_advices_sc;
                $_keys['overall'] += $review->tools_and_advices_sc;
            }
            if(in_array('rates_sc', $keys)){
                $_keys['rates_sc'] += $review->rates_sc;
                $_keys['overall'] += $review->rates_sc;
            }
            if(in_array('investment_options_sc', $keys)){
                $_keys['investment_options_sc'] += $review->investment_options_sc;
                $_keys['overall'] += $review->investment_options_sc;
            }
            if(in_array('product_condition_sc', $keys)){
                $_keys['product_condition_sc'] += $review->product_condition_sc;
                $_keys['overall'] += $review->product_condition_sc;
            }
        }
        
        foreach($_keys as $k => $v){
            $_keys[$k] = round($v / (count($reviews) > 0 ? count($reviews) : 1), 1);
        }
        
        $_keys['overall'] = round($_keys['overall'] / count($keys), 1);
        
        if(count($reviews) == 0){
           $_keys['overall'] = 'n.v.t.'; 
        }
        
        return $_keys;
    }  
    
    public function save(){
        global $wpdb;
        if($this->id !== NULL){
            $wpdb->update($wpdb->prefix.'broker_provider_reviews', [
                'title' => $this->title,
                'comment' => $this->comment,
                'author' => $this->author,
                'customer_service_sc' => $this->customer_service_sc,
                'tools_and_advices_sc' => $this->tools_and_advices_sc,
                'rates_sc' => $this->rates_sc,
                'investment_options_sc' => $this->investment_options_sc,
                'product_condition_sc' => $this->product_condition_sc,
                'provider_id' => $this->provider_id
            ], [
                'id' => $this->id
            ]);
        }else{
            $wpdb->insert($wpdb->prefix.'broker_provider_reviews', [
                'title' => $this->title,
                'comment' => $this->comment,
                'author' => $this->author,
                'customer_service_sc' => $this->customer_service_sc,
                'tools_and_advices_sc' => $this->tools_and_advices_sc,
                'rates_sc' => $this->rates_sc,
                'investment_options_sc' => $this->investment_options_sc,
                'product_condition_sc' => $this->product_condition_sc,
                'provider_id' => $this->provider_id
            ]);
        }
    }
    
    public static function delete($id){
        global $wpdb;
        $wpdb->query($wpdb->prepare("
            DELETE 
              FROM ".$wpdb->prefix."broker_provider_reviews
             WHERE id = %d 
        ", $id));
    }
}
