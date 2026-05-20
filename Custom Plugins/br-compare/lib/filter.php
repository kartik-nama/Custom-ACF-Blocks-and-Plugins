<?php

require_once(__DIR__.'/../classes/Provider.php');
require_once(__DIR__.'/../classes/Review.php');
require_once(__DIR__.'/../lib/functions.php');

class BRFilter{

    public $filter_providers = [];
    public $filter_types = [];
    public $providers, $reviews;

    public function __construct(){
        $this->providers = BRProvider::all();
        $this->reviews = BRReview::all();
    }

    public function setFilterValues($filter_providers){
        $this->filter_providers = $filter_providers;
    }
    
    public function setFilterValuesTypes($filter_types){
        $this->filter_types = $filter_types;
    }
    
    public function getAllProviders(){ 
        return BRProvider::all();
    }
    
    public static function getAllProvidersWithOnlineBroker(){
        $all = BRProvider::all();
        $count = 0;
        foreach($all as $p){
            if($p->account_type_online_broker){
                $count++;
            }
        }
        return $count;
    }
    
        
    public static function getAllProvidersWithSecurityAccount(){
        $all = BRProvider::all();
        $count = 0;
        foreach($all as $p){
            if($p->account_type_security_account){
                $count++;
            }
        }
        return $count;
    }
    
        
    public static function getAllProvidersWithAssetManagement(){
        $all = BRProvider::all();
        $count = 0;
        foreach($all as $p){
            if($p->tools_asset_management){
                $count++;
            }
        }
        return $count;
    }

    public function getResults($sort_order = 'costs_asc', $provider_filter_excluded = false){
    
        foreach($_GET as $key => $val){
            if($key == 'account_type_online_broker' || $key == 'account_type_security_account' || $key == 'tools_asset_management'){
                continue;                
            }
            foreach($this->providers as $k => $provider){
                if(isset($provider->{$key}) && !$provider->{$key} && $provider->id){
                    unset($this->providers[$k]);
                }else if(!empty($this->filter_providers) && !in_array($provider->id, $this->filter_providers)){
                    unset($this->providers[$k]);
                }
            }
        }
        
        // Todo als alle aanbieders typen geselecteerd -> toon dan ook alles
        
        foreach($this->providers as $k => $provider){
            if(!empty($this->filter_types)){
                $unset = true;
                foreach($this->filter_types as $type){
                    if(isset($provider->{$type}) && $provider->{$type}){
                        $unset = false;
                    }
                }
                if($unset){
                    unset($this->providers[$k]);
                }
                $i++;
            }
        }
        
        // Todo
        
        /*foreach($this->providers as $k => $provider){
            if(!empty($this->filter_providers) && !in_array($provider->id, $this->filter_providers)){
                unset($this->providers[$k]);
                continue;
            }
            $provider_excluded = true;
            if(!empty($_GET)){
                 
                foreach($_GET as $key => $val){
                    if($key == 'providers'){
                        continue;
                    }
                    if(isset($provider->{$key}) && (bool)$provider->{$key} && $provider->id){
                        $provider_excluded = false;
                    }
                }
                if($provider_excluded == true){
                    unset($this->providers[$k]);
                }
            }
        }*/
    
        usort($this->providers, function($a, $b) use ($sort_order){
            if($sort_order == 'costs_asc'){
                return $a->transaction_costs > $b->transaction_costs;
            }else{
                return $b->transaction_costs > $a->transaction_costs;
            }
        });
        return $this->providers;
    }
}
