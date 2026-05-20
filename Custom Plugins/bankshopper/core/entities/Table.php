<?php

namespace Bankshopper\Entities;

defined('ABSPATH') OR exit;

/**
 * Entity table, use as enum
 * 
 * Contains identifiers for Table.
 *
 * @since 2018-02-16
 * 
 * @author Piet Rol <info@preliot.nl>
 * @version 1.0
 */
abstract class Table {

    const LOAN_CAR = 'autoleningen';
    const LOAN_GREEN = 'groene-leningen';
    const LOAN_MORTGAGE = 'hypothecaire-leningen';
    const LOAN_PERSONAL = 'persoonlijke-leningen';
    const LOAN_RENOVATION = 'renovatieleningen';
    const LOAN_COMBINE = 'samenvoegen-leningen';

    const ACCOUNT_SAVINGS_CERTIFICATE = 'kasbons';
    const ACCOUNT_SAVINGS_PENSION_FUND = 'pensioenspaarfondsen';
    const ACCOUNT_SAVINGS_SUBSCRIPTION =  'spaarabonnementen';
    const ACCOUNT_SAVINGS =  'spaarrekeningen';
    const ACCOUNT_SAVINGS_BABY =  'spaarrekeningen-baby';
    const ACCOUNT_SAVINGS_COMPANY =  'spaarrekeningen-ondernemingen';
    const ACCOUNT_SAVINGS_HIGHLIGHTED =  'spaarrekeningen-uitgelicht';
    const ACCOUNT_SAVINGS_SIMULATOR =  'spaarsimulator';
    const ACCOUNT_SAVINGS_TEST =  'spaartest';
    const ACCOUNT_SAVINGS_TERM =  'termijnrekeningen';
    
    const INSURANCE_LONG_TERM_SAVING = 'langetermijnsparen';
    const INSURANCE_RETIREMENT = 'pensioen';
    const INSURANCE_SAVINGS = 'tak21';
    
    const BANK_RATING = 'bank-ratings';
    const BANK_BIC = 'banks';
    const BANK_BROKER = 'brokers';
    const BANK_FREE_SIGHT = 'gratis-zichtrekeningen';
    const BANK_LEGACY_FILE = 'nalatenschapsdossier';
    const BANK_TRANSFER_COSTS = 'transfer-kosten';
    
    const CREDIT_CARD = 'kredietkaarten';
    
    /**
     * Get related post type
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * 
     * @version     1.0.0     2018-02-16
     * 
     * @param       string    $table        Table name (use constants from this class)
     * 
     * @return      PostType|null           Returns related post type or null when not found
     */
    public static function getRelatedPostType($table) {

        $post_type = null;

        switch ($table) {
            case self::LOAN_CAR;    //ok
            case self::LOAN_GREEN;
            case self::LOAN_MORTGAGE;
            case self::LOAN_PERSONAL;
            case self::LOAN_RENOVATION:
            case self::LOAN_COMBINE:
                $post_type = \Bankshopper\Entities\PostType::POST_TYPE_BANK_LOAN;
                break;

            case self::ACCOUNT_SAVINGS_CERTIFICATE: //ok
            case self::ACCOUNT_SAVINGS_PENSION_FUND:
            case self::ACCOUNT_SAVINGS_SUBSCRIPTION:
            case self::ACCOUNT_SAVINGS:
            case self::ACCOUNT_SAVINGS_BABY:
            case self::ACCOUNT_SAVINGS_COMPANY;
            case self::ACCOUNT_SAVINGS_HIGHLIGHTED:
            case self::ACCOUNT_SAVINGS_SIMULATOR;
            case self::ACCOUNT_SAVINGS_TEST:
            case self::ACCOUNT_SAVINGS_TERM:
                $post_type = \Bankshopper\Entities\PostType::POST_TYPE_BANK_ACCOUNT;
                break;
            
            case self::INSURANCE_LONG_TERM_SAVING;  //ok
            case self::INSURANCE_RETIREMENT;
            case self::INSURANCE_SAVINGS;
                $post_type = \Bankshopper\Entities\PostType::POST_TYPE_BANK_INSURANCE;
                break;
            
            case self::BANK_RATING:     //ok
            case self::BANK_BIC:
                
            case self::BANK_BROKER:
            case self::BANK_FREE_SIGHT;
            case self::BANK_LEGACY_FILE;
            case self::BANK_TRANSFER_COSTS:
                $post_type = \Bankshopper\Entities\PostType::POST_TYPE_BANK_BANK;
                break;
            
            case self::CREDIT_CARD: //ok
                $post_type = \Bankshopper\Entities\PostType::POST_TYPE_BANK_CREDITCARD;
                break;
            
            case -1:    //ok
                \Bankshopper\libraries\Log::debug('No related post type found, because -1 (no choice) was given. File: ' . __FILE__ . ', Function: ' . __FUNCTION__);
                break;

            default:    //ok
                \Bankshopper\libraries\Log::warning("No related post type found for table '{$table}'. File: " . __FILE__ . ', Function: ' . __FUNCTION__);
                break;
        }
      
        return $post_type;
    }

}

/* End of file Table.php */