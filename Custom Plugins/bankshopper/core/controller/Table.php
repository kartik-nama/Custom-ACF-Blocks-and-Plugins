<?php

namespace Bankshopper\Controller;

defined('ABSPATH') OR exit;

/**
 * Table controller class
 * 
 * @author      Piet Rol    <info@preliot.nl>
 * @copyright   Preliot, Piet Rol
 * 
 */
class Table {

    /**
     * Get posts for table (and apply manual sorting, etc)
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * 
     * @version     1.0.0       2018-02-16
     * 
     * @param       string      $tableName                Table name, use enum Bankshopper\Entities\TableName
     * @param       array       $manualSortedPosts        Optional. Manual sorted post order to (partially) override sort order. Key is sort order. Default array(), meaning no override.
     * 
     * @return      array       Array of posts or empty array
     */
    public static function getPosts($tableName, $manualSortedPosts = array()) {
        $posts = self::getPostsRaw($tableName);
      
        if (is_array($manualSortedPosts) && $manualSortedPosts) { //ok 
            $posts = self::applyManualSorting($posts, $manualSortedPosts);
        }
       

        return is_array($posts) ? $posts : array();
    }

    /**
     * Get array of post ids for given tableName from model
     * Note: All code removed from templates and abstracted to this function. Was necessary, because query code was also needed elsewhere.
     * Note: basic sort (without list.js sort) can be done here.
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * 
     * @version     1.0.0     2018-02-20
     * @version     1.1.0     2018-02-20        $orderBy added
     * 
     * @param       string    $tableName                Table name, use enum Bankshopper\Entities\TableName
     * 
     * @return      array     Array of posts or empty array
     */
    private static function getPostsRaw($tableName) {

        $postType = $termType = $termId = null;
        $metaQuery = $orderBy = array();
           
        switch ($tableName) {

            case \Bankshopper\Entities\Table::LOAN_CAR:  //ok
                $termType = \Bankshopper\Entities\TermType::BANK_LOAN;
                $termId = \Bankshopper\Entities\TermId::LOAN_CAR;
                break;

            case \Bankshopper\Entities\Table::BANK_RATING:  //ok
                $termType = \Bankshopper\Entities\TermType::BANK_BANK;
                $termId = \Bankshopper\Entities\TermId::BANK_RATING;
                $metaQuery = array(
                    'relation' => 'OR',
                    array(
                        'key' => 'bank-show-rating',
                        'value' => '1',
                    ),
                    array(
                        'key' => 'bank-show-rating',
                        'compare' => 'NOT EXISTS',
                ));
                $orderBy = array('post_title' => 'ASC');
                break;

            case \Bankshopper\Entities\Table::BANK_BIC:  //ok
                $termType = \Bankshopper\Entities\TermType::BANK_BANK;
                $termId = \Bankshopper\Entities\TermId::BANK_BIC;
               
                $metaQuery = array(
                    array(
                        'key' => 'bank-bank-bic',
                        'compare' => 'exists',
                    ),
                    array(
                        'key' => 'bank-bank-bic',
                        'value' => '',
                        'compare' => '!=',
                ));
                break;

            case \Bankshopper\Entities\Table::BANK_BROKER:  //ok
                $termType = \Bankshopper\Entities\TermType::BANK_BANK;
                $termId = \Bankshopper\Entities\TermId::BANK_BROKER;
                $metaQuery = array(
                    array(
                        'key' => 'bank-broker-kosten',
                        'compare' => 'exists',
                    ),
                    array(
                        'key' => 'bank-broker-kosten',
                        'value' => '',
                        'compare' => '!=',
                ));
                $orderBy = array('post_title' => 'ASC');
                break;

            case \Bankshopper\Entities\Table::BANK_FREE_SIGHT:  //ok
                $termType = \Bankshopper\Entities\TermType::BANK_BANK;
                $termId = \Bankshopper\Entities\TermId::BANK_FREE_SIGHT;
                $metaQuery = array(
                    array(
                        'key' => 'bank-gratis-zichtrekeningen',
                        'compare' => 'exists',
                    ),
                    array(
                        'key' => 'bank-gratis-zichtrekeningen',
                        'value' => '',
                        'compare' => '!=',
                ));
                break;

            case \Bankshopper\Entities\Table::LOAN_GREEN:  //ok
                $termType = \Bankshopper\Entities\TermType::BANK_LOAN;
                $termId = \Bankshopper\Entities\TermId::LOAN_GREEN;
                break;

            case \Bankshopper\Entities\Table::LOAN_MORTGAGE:  //ok
                $termType = \Bankshopper\Entities\TermType::BANK_LOAN;
                $termId = \Bankshopper\Entities\TermId::LOAN_MORTGAGE;
                break;

            case \Bankshopper\Entities\Table::ACCOUNT_SAVINGS_CERTIFICATE:  //ok
                $termType = \Bankshopper\Entities\TermType::BANK_ACCOUNT;
                $termId = \Bankshopper\Entities\TermId::ACCOUNT_SAVINGS_CERTIFICATE;
                break;

            case \Bankshopper\Entities\Table::CREDIT_CARD:  //ok
                $termType = \Bankshopper\Entities\TermType::BANK_CREDITCARD;
                $termId = \Bankshopper\Entities\TermId::CREDIT_CARD;
                break;

            case \Bankshopper\Entities\Table::INSURANCE_LONG_TERM_SAVING:  //ok
                $termType = \Bankshopper\Entities\TermType::BANK_INSURANCE;
                $termId = \Bankshopper\Entities\TermId::INSURANCE_LONG_TERM_SAVING;
                break;

            case \Bankshopper\Entities\Table::BANK_LEGACY_FILE:  //ok
                $termType = \Bankshopper\Entities\TermType::BANK_BANK;
                $termId = \Bankshopper\Entities\TermId::BANK_LEGACY_FILE;
                $metaQuery = array(
                    array(
                        'key' => 'bank-nalatenschapsdossier',
                        'compare' => 'exists',
                    ),
                    array(
                        'key' => 'bank-nalatenschapsdossier',
                        'value' => '',
                        'compare' => '!=',
                ));
                break;

            case \Bankshopper\Entities\Table::INSURANCE_RETIREMENT:  //ok
                $termType = \Bankshopper\Entities\TermType::BANK_INSURANCE;
                $termId = \Bankshopper\Entities\TermId::INSURANCE_RETIREMENT;
                break;

            case \Bankshopper\Entities\Table::ACCOUNT_SAVINGS_PENSION_FUND:  //ok
                $termType = \Bankshopper\Entities\TermType::BANK_ACCOUNT;
                $termId = \Bankshopper\Entities\TermId::ACCOUNT_SAVINGS_PENSION_FUND;
                break;

            case \Bankshopper\Entities\Table::LOAN_PERSONAL:  //ok
                $termType = \Bankshopper\Entities\TermType::BANK_LOAN;
                $termId = \Bankshopper\Entities\TermId::LOAN_PERSONAL;
                break;

            case \Bankshopper\Entities\Table::LOAN_RENOVATION:  //ok
                $termType = \Bankshopper\Entities\TermType::BANK_LOAN;
                $termId = \Bankshopper\Entities\TermId::LOAN_RENOVATION;
                break;

            case \Bankshopper\Entities\Table::LOAN_COMBINE:  //ok                
                $termType = \Bankshopper\Entities\TermType::BANK_LOAN;
                $termId = \Bankshopper\Entities\TermId::LOAN_COMBINE;
                break;

            case \Bankshopper\Entities\Table::ACCOUNT_SAVINGS_SUBSCRIPTION:  //ok 
                $termType = \Bankshopper\Entities\TermType::BANK_ACCOUNT;
                $termId = \Bankshopper\Entities\TermId::ACCOUNT_SAVINGS_SUBSCRIPTION;
                /*
                  $metaQuery => array(
                  'relation' => 'OR',
                  array(
                  'key' => 'bank-rekening-uitgelicht',
                  'compare' => 'NOT EXISTS',
                  ),
                  array(
                  'key' => 'bank-rekening-uitgelicht',
                  'value' => '1',
                  'compare' => '!=',
                  ),
                  ),
                 */
                break;

            case \Bankshopper\Entities\Table::ACCOUNT_SAVINGS_BABY:  //ok 
                $termType = \Bankshopper\Entities\TermType::BANK_ACCOUNT;
                $termId = \Bankshopper\Entities\TermId::ACCOUNT_SAVINGS_BABY;
                break;

            case \Bankshopper\Entities\Table::ACCOUNT_SAVINGS_COMPANY:  //ok 
                $termType = \Bankshopper\Entities\TermType::BANK_ACCOUNT;
                $termId = \Bankshopper\Entities\TermId::ACCOUNT_SAVINGS_COMPANY;
                break;

            case \Bankshopper\Entities\Table::ACCOUNT_SAVINGS:  //ok 
                $termType = \Bankshopper\Entities\TermType::BANK_ACCOUNT;
                $termId = \Bankshopper\Entities\TermId::ACCOUNT_SAVINGS;
                /*
                  $metaQuery => array(
                  'relation' => 'OR',
                  array(
                  'key' => 'bank-rekening-uitgelicht',
                  'compare' => 'NOT EXISTS',
                  ),
                  array(
                  'key' => 'bank-rekening-uitgelicht',
                  'value' => '1',
                  'compare' => '!=',
                  ),
                  ),
                 */
                break;

            case \Bankshopper\Entities\Table::ACCOUNT_SAVINGS_SIMULATOR:  //ok 
                $termType = \Bankshopper\Entities\TermType::BANK_ACCOUNT;
                $termId = \Bankshopper\Entities\TermId::ACCOUNT_SAVINGS_SIMULATOR;
                break;

            case \Bankshopper\Entities\Table::ACCOUNT_SAVINGS_TEST:  //ok 
                $termType = \Bankshopper\Entities\TermType::BANK_ACCOUNT;
                $termId = \Bankshopper\Entities\TermId::ACCOUNT_SAVINGS_TEST;
                break;

            case \Bankshopper\Entities\Table::INSURANCE_SAVINGS:  //ok  
                $termType = \Bankshopper\Entities\TermType::BANK_INSURANCE;
                $termId = \Bankshopper\Entities\TermId::INSURANCE_SAVINGS;
                break;

            case \Bankshopper\Entities\Table::ACCOUNT_SAVINGS_TERM:  //ok  
                $termType = \Bankshopper\Entities\TermType::BANK_ACCOUNT;
                $termId = \Bankshopper\Entities\TermId::ACCOUNT_SAVINGS_TERM;
                break;

            case \Bankshopper\Entities\Table::BANK_TRANSFER_COSTS:  //ok  
                $termType = \Bankshopper\Entities\TermType::BANK_BANK;
                $termId = \Bankshopper\Entities\TermId::BANK_TRANSFER_COSTS;
                $metaQuery = array(
                    array(
                        'key' => 'bank-transfer-kosten',
                        'compare' => 'exists',
                    ),
                    array(
                        'key' => 'bank-transfer-kosten',
                        'value' => '',
                        'compare' => '!=',
                ));
                $orderBy = array('post_title' => 'ASC');
                break;

            default:    //ok
                \Bankshopper\libraries\Log::error("No posts could be retrieved, because table name '{$tableName}' was unknown. File: " . __FILE__ . ', Function: ' . __FUNCTION__);
                return array();
        }
        
        $postType = \Bankshopper\Entities\Table::getRelatedPostType($tableName);
      
        return \Bankshopper\Model\Table::getPosts($postType , $termType, $termId, $metaQuery, $orderBy);
    }

    /**
     * Apply manual sorting (if in place). When there are posts left that are manual sorted, they are simply put behind the manual sorted onces.
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * @version     1.0.0     2018-02-16
     * 
     * @param       array     $posts                    Array of posts ids
     * @param       array     $postSortOrderManual      Array of post ids,  (partial) manual sorted. Key = sort order.
     *     
     * @return      array     Array of sorted posts
     */
    protected static function applyManualSorting($posts, $postSortOrderManual) {
        $sortedPosts = array();

        if (is_array($postSortOrderManual) && $postSortOrderManual) {   //ok
            //sort array on keys
            ksort($postSortOrderManual, SORT_NUMERIC);

            foreach ($postSortOrderManual as $singleSortedPost) {
                $postKey = array_search($singleSortedPost, $posts);
                if ($postKey !== false) {
                    $sortedPosts[] = (int) $singleSortedPost;
                    unset($posts[$postKey]);
                }
            }

            $sortedPosts = array_merge($sortedPosts, (array) $posts);
        } else {    //ok
            $sortedPosts = $posts;
        }

        return $sortedPosts;
    }

}
