<?php

class BRProvider{
    public $name;
    public $logo_url; 
    public $description_nl;
    public $description_fr; 
    public $offer_nl;                                 
    public $offer_fr;
	public $email;
	public $website_url_nl;
	public $website_url_fr;
    public $account_type_online_broker;
    public $account_type_security_account;            
    public $experience_beginner;                      
    public $experience_advanced;                      
    public $investment_opportunities_shares;          
    public $investment_opportunities_bonds;           
    public $investment_opportunities_mutual_bonds;    
    public $investment_opportunities_futures;         
    public $investment_opportunities_options;         
    public $investment_opportunities_etfs;            
    public $investment_opportunities_turbos;          
    public $tools_asset_management;                   
    public $tools_online_courses;                     
    public $tools_technical_analysis;                 
    public $tools_analist_reports;                    
    public $tools_shadow_wallet;                      
    public $tools_autotrading;                        
    public $has_banking_license;                      
    public $has_belgian_cs;                           
    public $current_account_mandatory;                
    public $orders_by_phone;                          
    public $online_trading_platform;                  
    public $has_mobile_app;                           
    public $price_category;                           
    public $minimum_starting_assets;                  
    public $custody_fee;                              
    public $incoming_effects_transfer;                
    public $outgoing_effects_transfer;                
    public $prices_pdf_nl;             
    public $prices_pdf_fr;                  
    public $transaction_costs;  
    public $list_items_nl;        
    public $list_items_fr;                     
    public $id; 
    
    public function __construct(
        $name, 
        $logo_url, 
        $description_nl, 
        $description_fr, 
        $offer_nl,                                
        $offer_fr,
	    $email,
        $website_url_nl,                             
        $website_url_fr,                             
        $account_type_online_broker,              
        $account_type_security_account,           
        $experience_beginner,                     
        $experience_advanced,                     
        $investment_opportunities_shares,         
        $investment_opportunities_bonds,          
        $investment_opportunities_mutual_bonds,   
        $investment_opportunities_futures,        
        $investment_opportunities_options,        
        $investment_opportunities_etfs,           
        $investment_opportunities_turbos,         
        $tools_asset_management,                  
        $tools_online_courses,                    
        $tools_technical_analysis,                
        $tools_analist_reports,                   
        $tools_shadow_wallet,                     
        $tools_autotrading,                       
        $has_banking_license,                     
        $has_belgian_cs,                          
        $current_account_mandatory,               
        $orders_by_phone,                         
        $online_trading_platform,                 
        $has_mobile_app,                          
        $price_category,                          
        $minimum_starting_assets,                 
        $custody_fee,                             
        $incoming_effects_transfer,               
        $outgoing_effects_transfer,               
        $prices_pdf_nl, 
        $prices_pdf_fr,                               
        $transaction_costs, 
        $list_items_nl,      
        $list_items_fr,                  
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
        $this->website_url_nl = $website_url_nl;
        $this->website_url_fr = $website_url_fr;
        $this->account_type_online_broker = $account_type_online_broker;
        $this->account_type_security_account = $account_type_security_account;           
        $this->experience_beginner = $experience_beginner;                     
        $this->experience_advanced = $experience_advanced;                     
        $this->investment_opportunities_shares = $investment_opportunities_shares;         
        $this->investment_opportunities_bonds = $investment_opportunities_bonds;          
        $this->investment_opportunities_mutual_bonds = $investment_opportunities_mutual_bonds;   
        $this->investment_opportunities_futures = $investment_opportunities_futures;        
        $this->investment_opportunities_options = $investment_opportunities_options;        
        $this->investment_opportunities_etfs = $investment_opportunities_etfs;           
        $this->investment_opportunities_turbos = $investment_opportunities_turbos;         
        $this->tools_asset_management = $tools_asset_management;                  
        $this->tools_online_courses = $tools_online_courses;                    
        $this->tools_technical_analysis = $tools_technical_analysis;                
        $this->tools_analist_reports = $tools_analist_reports;                   
        $this->tools_shadow_wallet = $tools_shadow_wallet;                     
        $this->tools_autotrading = $tools_autotrading;                       
        $this->has_banking_license = $has_banking_license;                     
        $this->has_belgian_cs = $has_belgian_cs;                          
        $this->current_account_mandatory = $current_account_mandatory;               
        $this->orders_by_phone = $orders_by_phone;                         
        $this->online_trading_platform = $online_trading_platform;                 
        $this->has_mobile_app = $has_mobile_app;                          
        $this->price_category = $price_category;                              
        $this->minimum_starting_assets = $minimum_starting_assets;                 
        $this->custody_fee = $custody_fee;                             
        $this->incoming_effects_transfer = $incoming_effects_transfer;               
        $this->outgoing_effects_transfer = $outgoing_effects_transfer;               
        $this->prices_pdf_nl = $prices_pdf_nl;   
        $this->prices_pdf_fr = $prices_pdf_fr;                            
        $this->transaction_costs = $transaction_costs;
        $this->list_items_nl = $list_items_nl;     
        $this->list_items_fr = $list_items_fr;                       
    }
    
    public static function by_name($name){
        global $wpdb;
        $row = $wpdb->get_row($wpdb->prepare("
            SELECT *
              FROM ".$wpdb->prefix."broker_providers
             WHERE name = %s 
        ", $name));
        
        if($row !== NULL){
            return new BRProvider(
                $row->name,
                $row->logo_url,
                $row->description_nl,
                $row->description_fr,
                $row->offer_nl,                                
                $row->offer_fr,                                
                $row->email,
                $row->website_url_nl,
                $row->website_url_fr,
                $row->account_type_online_broker,
                $row->account_type_security_account,           
                $row->experience_beginner,                     
                $row->experience_advanced,                     
                $row->investment_opportunities_shares,         
                $row->investment_opportunities_bonds,          
                $row->investment_opportunities_mutual_bonds,   
                $row->investment_opportunities_futures,        
                $row->investment_opportunities_options,        
                $row->investment_opportunities_etfs,           
                $row->investment_opportunities_turbos,         
                $row->tools_asset_management,                  
                $row->tools_online_courses,                    
                $row->tools_technical_analysis,                
                $row->tools_analist_reports,                   
                $row->tools_shadow_wallet,                     
                $row->tools_autotrading,                       
                $row->has_banking_license,                     
                $row->has_belgian_cs,                          
                $row->current_account_mandatory,               
                $row->orders_by_phone,                         
                $row->online_trading_platform,                 
                $row->has_mobile_app,                          
                $row->price_category,                             
                $row->minimum_starting_assets,                 
                $row->custody_fee,                             
                $row->incoming_effects_transfer,               
                $row->outgoing_effects_transfer,               
                $row->prices_pdf_nl,   
                $row->prices_pdf_fr,                           
                $row->transaction_costs,   
                $row->list_items_nl,
                $row->list_items_fr,                    
                $row->id                       
            );
        }
        return NULL;
    }
    
    public static function all(){

    	global $wpdb;
        $rows = $wpdb->get_results("
            SELECT *
              FROM ".$wpdb->prefix."broker_providers
            ORDER BY name ASC  
        ");
        $providers = [];
        foreach($rows as $row){
            $providers[] = new BRProvider(
                $row->name,
                $row->logo_url,
                $row->description_nl,
                $row->description_fr,
                $row->offer_nl,                                
                $row->offer_fr,                                
                $row->email,
                $row->website_url_nl,
                $row->website_url_fr,
                $row->account_type_online_broker,
                $row->account_type_security_account,           
                $row->experience_beginner,                     
                $row->experience_advanced,                     
                $row->investment_opportunities_shares,         
                $row->investment_opportunities_bonds,          
                $row->investment_opportunities_mutual_bonds,   
                $row->investment_opportunities_futures,        
                $row->investment_opportunities_options,        
                $row->investment_opportunities_etfs,           
                $row->investment_opportunities_turbos,         
                $row->tools_asset_management,                  
                $row->tools_online_courses,                    
                $row->tools_technical_analysis,                
                $row->tools_analist_reports,                   
                $row->tools_shadow_wallet,                     
                $row->tools_autotrading,                       
                $row->has_banking_license,                     
                $row->has_belgian_cs,                          
                $row->current_account_mandatory,               
                $row->orders_by_phone,                         
                $row->online_trading_platform,                 
                $row->has_mobile_app,                          
                $row->price_category,                             
                $row->minimum_starting_assets,                 
                $row->custody_fee,                             
                $row->incoming_effects_transfer,               
                $row->outgoing_effects_transfer,               
                $row->prices_pdf_nl,    
                $row->prices_pdf_fr,                             
                $row->transaction_costs,
                $row->list_items_nl,
                $row->list_items_fr,                       
                $row->id
            );
        }
        return $providers;
    }
    
    public static function by_id($id){
        $provider = static::by_ids([$id]);
        if(count($provider) > 0){
            return $provider[0];
        }
        return NULL;
    }
    
    public static function by_ids($ids){
        global $wpdb;
        $ids = implode(', ', $ids);
        
        $rows = $wpdb->get_results($wpdb->prepare("
            SELECT *
              FROM ".$wpdb->prefix."broker_providers
             WHERE id IN (%s)
        ", $ids));
        
        $providers = [];
        foreach($rows as $row){
            $providers[] = new BRProvider(
                $row->name,
                $row->logo_url,
                $row->description_nl,
                $row->description_fr,
                $row->offer_nl,                                
                $row->offer_fr,                                
                $row->email,
                $row->website_url_nl,
                $row->website_url_fr,
                $row->account_type_online_broker,
                $row->account_type_security_account,           
                $row->experience_beginner,                     
                $row->experience_advanced,                     
                $row->investment_opportunities_shares,         
                $row->investment_opportunities_bonds,          
                $row->investment_opportunities_mutual_bonds,   
                $row->investment_opportunities_futures,        
                $row->investment_opportunities_options,        
                $row->investment_opportunities_etfs,           
                $row->investment_opportunities_turbos,         
                $row->tools_asset_management,                  
                $row->tools_online_courses,                    
                $row->tools_technical_analysis,                
                $row->tools_analist_reports,                   
                $row->tools_shadow_wallet,                     
                $row->tools_autotrading,                       
                $row->has_banking_license,                     
                $row->has_belgian_cs,                          
                $row->current_account_mandatory,               
                $row->orders_by_phone,                         
                $row->online_trading_platform,                 
                $row->has_mobile_app,                          
                $row->price_category,                             
                $row->minimum_starting_assets,                 
                $row->custody_fee,                             
                $row->incoming_effects_transfer,               
                $row->outgoing_effects_transfer,               
                $row->prices_pdf_nl,   
                $row->prices_pdf_fr,                            
                $row->transaction_costs,
                $row->list_items_nl, 
                $row->list_items_fr,                      
                $row->id
            );
        }
        return $providers;
    }
    
    public function save(){
        global $wpdb;
        if($this->id !== NULL){
            $wpdb->update($wpdb->prefix.'broker_providers', [
                'name' =>                                   $this->name,
                'logo_url' =>                               $this->logo_url,
                'description_nl' =>                         $this->description_nl,
                'description_fr' =>                         $this->description_fr,
                'offer_nl' =>                               $this->offer_nl,                             
                'offer_fr' =>                               stripslashes($this->offer_fr),                             
                'email' =>                                  $this->email,
                'website_url_nl' =>                         $this->website_url_nl,
                'website_url_fr' =>                         $this->website_url_fr,
                'account_type_online_broker' =>             $this->account_type_online_broker,
                'account_type_security_account' =>          $this->account_type_security_account,         
                'experience_beginner' =>                    $this->experience_beginner,                   
                'experience_advanced' =>                    $this->experience_advanced,                   
                'investment_opportunities_shares' =>        $this->investment_opportunities_shares,       
                'investment_opportunities_bonds' =>         $this->investment_opportunities_bonds,        
                'investment_opportunities_mutual_bonds' =>  $this->investment_opportunities_mutual_bonds, 
                'investment_opportunities_futures' =>       $this->investment_opportunities_futures,      
                'investment_opportunities_options' =>       $this->investment_opportunities_options,      
                'investment_opportunities_etfs' =>          $this->investment_opportunities_etfs,        
                'investment_opportunities_turbos' =>        $this->investment_opportunities_turbos,       
                'tools_asset_management' =>                 $this->tools_asset_management,                
                'tools_online_courses' =>                   $this->tools_online_courses,                  
                'tools_technical_analysis' =>               $this->tools_technical_analysis,              
                'tools_analist_reports' =>                  $this->tools_analist_reports,                 
                'tools_shadow_wallet' =>                    $this->tools_shadow_wallet,                   
                'tools_autotrading' =>                      $this->tools_autotrading,                     
                'has_banking_license' =>                    $this->has_banking_license,                   
                'has_belgian_cs' =>                         $this->has_belgian_cs,                        
                'current_account_mandatory' =>              $this->current_account_mandatory,             
                'orders_by_phone' =>                        $this->orders_by_phone,                       
                'online_trading_platform' =>                $this->online_trading_platform,               
                'has_mobile_app' =>                         $this->has_mobile_app,                        
                'price_category' =>                         $this->price_category,                        
                'minimum_starting_assets' =>                $this->minimum_starting_assets,               
                'custody_fee' =>                            $this->custody_fee,                           
                'incoming_effects_transfer' =>              $this->incoming_effects_transfer,             
                'outgoing_effects_transfer' =>              $this->outgoing_effects_transfer,             
                'prices_pdf_nl' =>                          $this->prices_pdf_nl,  
                'prices_pdf_fr' =>                          $this->prices_pdf_fr,                               
                'transaction_costs' =>                      $this->transaction_costs,
                'list_items_nl' =>                          $this->list_items_nl,
                'list_items_fr' =>                          $this->list_items_fr                    
            ], [
                'id' => $this->id
            ]);
        }else{
            $wpdb->insert($wpdb->prefix.'broker_providers', [
                'name' =>                                   $this->name,
                'logo_url' =>                               $this->logo_url,
                'description_nl' =>                         $this->description_nl,
                'description_fr' =>                         $this->description_fr,
                'offer_nl' =>                               $this->offer_nl,                             
                'offer_fr' =>                               $this->offer_fr,
                'email' =>                                  $this->email,
                'website_url_nl' =>                         $this->website_url_nl,
                'website_url_fr' =>                         $this->website_url_fr,
                'account_type_online_broker' =>             $this->account_type_online_broker,
                'account_type_security_account' =>          $this->account_type_security_account,         
                'experience_beginner' =>                    $this->experience_beginner,                   
                'experience_advanced' =>                    $this->experience_advanced,                   
                'investment_opportunities_shares' =>        $this->investment_opportunities_shares,       
                'investment_opportunities_bonds' =>         $this->investment_opportunities_bonds,        
                'investment_opportunities_mutual_bonds' =>  $this->investment_opportunities_mutual_bonds, 
                'investment_opportunities_futures' =>       $this->investment_opportunities_futures,      
                'investment_opportunities_options' =>       $this->investment_opportunities_options,      
                'investment_opportunities_etfs' =>          $this->investment_opportunities_etfs,        
                'investment_opportunities_turbos' =>        $this->investment_opportunities_turbos,       
                'tools_asset_management' =>                 $this->tools_asset_management,                
                'tools_online_courses' =>                   $this->tools_online_courses,                  
                'tools_technical_analysis' =>               $this->tools_technical_analysis,              
                'tools_analist_reports' =>                  $this->tools_analist_reports,                 
                'tools_shadow_wallet' =>                    $this->tools_shadow_wallet,                   
                'tools_autotrading' =>                      $this->tools_autotrading,                     
                'has_banking_license' =>                    $this->has_banking_license,                   
                'has_belgian_cs' =>                         $this->has_belgian_cs,                        
                'current_account_mandatory' =>              $this->current_account_mandatory,             
                'orders_by_phone' =>                        $this->orders_by_phone,                       
                'online_trading_platform' =>                $this->online_trading_platform,               
                'has_mobile_app' =>                         $this->has_mobile_app,                        
                'price_category' =>                         $this->price_category,                        
                'minimum_starting_assets' =>                $this->minimum_starting_assets,               
                'custody_fee' =>                            $this->custody_fee,                           
                'incoming_effects_transfer' =>              $this->incoming_effects_transfer,             
                'outgoing_effects_transfer' =>              $this->outgoing_effects_transfer,             
                'prices_pdf_nl' =>                          $this->prices_pdf_nl,  
                'prices_pdf_fr' =>                          $this->prices_pdf_fr,                            
                'transaction_costs' =>                      $this->transaction_costs,
                'list_items_nl' =>                          $this->list_items_nl,
                'list_items_fr' =>                          $this->list_items_fr
            ]);
            $this->id = $wpdb->insert_id;
        }
    }
    
    public static function delete($id){
        global $wpdb;
        $wpdb->query($wpdb->prepare("
            DELETE 
              FROM ".$wpdb->prefix."broker_providers
             WHERE id = %d 
        ", $id));
    }
    
    public function get_reviews(){
        return BRReview::by_provider_id($this->id);
    }
}
