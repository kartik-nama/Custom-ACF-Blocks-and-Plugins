<?php

class MGFilter{

    public $results = [], $amount, $duration, $formula;
    private $_cache = [];

    public function __construct($amount, $duration, $formula) {
        $this->amount = $amount;
        $this->duration = $duration;
        $this->formula = $formula;
    }

    public function allConfigurations(){
        if(!isset($this->_cache['all_configurations'])){
            $this->_cache['all_configurations'] = MGConfiguration::all();
        }
        return $this->_cache['all_configurations'];
    }

    public function allBanks(){
        if(!isset($this->_cache['all_banks'])){
            $this->_cache['all_banks'] = MGProvider::all(['exclude_configurations' => true]);
        }
        return $this->_cache['all_banks'];
    }

    public function getBank($id){
        return @reset(array_filter($this->allBanks(), function($x) use ($id){
            return $x->id == $id;
        }));
    }

    public function getResults(){
        //if(!isset($this->_cache['results'])) {
            $this->results = $this->allConfigurations();
            $this->_cache['results'] = array_filter($this->results, function ($x) {
                if ($x->formula == $this->formula) {
                    if ((int)$x->{'year_' . $this->duration} != 0) {
                        return true;
                    }
                }
                return false;
            });
            usort($this->_cache['results'], function($a, $b){
                return $a->interest_rate > $b->interest_rate;
            });
        //}
        return $this->_cache['results'];
    }
}
