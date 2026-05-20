<?php

namespace Bankshopper\Model;

defined('ABSPATH') OR exit;

/**
 * Table model class
 * 
 * @author      Piet Rol    <info@preliot.nl>
 * @copyright   Preliot, Piet Rol
 * 
 */
class Table {

    /**
     * Get posts for table
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * @see         https://codex.wordpress.org/Class_Reference/WP_Query#Order_.26_Orderby_Parameters
     *  
     * @version     1.0.0     2018-02-16
     * @version     1.1.0     2018-02-20    Split code to model & controller (moved sorting to controller)
     * 
     * @param       string              $postType                 PostType (use enum Bankshopper\Entities\PostType)
     * @param       string              $termType                 Optional. TermType (use enum Bankshopper\Entities\TermType). Default Null.
     * @param       array|string|null   $termId                   Optional. Array (multiple terms), string (single term) or null. Use enum Bankshopper\Entities\TermId for term ids. Default Null. 
     * @param       array               $metaQuery                Optional. Additional meta query to filter posts. Default array().
     * @param       array               $orderBy                  Optional. Additional order by to order posts. Use multiple orderby syntax, see link. Default array().
     * 
     * @return      array     Array of posts or empty array
     */
    public static function getPosts($postType, $termType = null, $termId = null, $metaQuery = array(), $orderBy = array()) {
        $posts = array();
        $arguments = self::getArguments($postType, $termType, $termId, $metaQuery, $orderBy);
          
        if (is_array($arguments) && $arguments) { //ok
            $posts = get_posts($arguments);
        } else {    //ok
            \Bankshopper\libraries\Log::error("No posts found for post type '{$postType}', because arguments where not there. File: " . __FILE__ . ', Function: ' . __FUNCTION__);
        }
       
        return is_array($posts) ? $posts : array();
    }

    /**
     * Get arguments (needed for getPosts)
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * @see         https://codex.wordpress.org/Class_Reference/WP_Query for query arguments
     * @version     1.0.0     2018-02-16
     * 
     * @param       string              $postType                 PostType (use enum Bankshopper\Entities\PostType)
     * @param       string              $termType                 Optional. TermType (use enum Bankshopper\Entities\TermType). Default Null.
     * @param       array|string|null   $termId                   Optional. Array (multiple terms), string (single term) or null. Use enum Bankshopper\Entities\TermId for term ids. Default NUll.
     * @param       array               $metaQuery                Optional. Additional meta query to filter posts. Default array().
     * @param       array               $orderBy                  Optional. Additional order by to order posts. Use multiple orderby syntax, see link. Default array().
     * 
     * @return      array     Array with arguments for Worpdress get_posts or empty array.
     */
    private static function getArguments($postType, $termType, $termId, $metaQuery = array(), $orderBy = array()) {
        $arguments = array();
        
        switch ($postType) {
            case \Bankshopper\Entities\PostType::POST_TYPE_BANK_LOAN:           //ok
            case \Bankshopper\Entities\PostType::POST_TYPE_BANK_ACCOUNT:        //ok
            case \Bankshopper\Entities\PostType::POST_TYPE_BANK_INSURANCE:      //ok
            case \Bankshopper\Entities\PostType::POST_TYPE_BANK_BANK:           //ok
            case \Bankshopper\Entities\PostType::POST_TYPE_BANK_CREDITCARD:     //ok
                $arguments = self::prepareArguments($postType, $termType, $termId, $metaQuery, $orderBy);
                break;

            default:    //ok
                \Bankshopper\libraries\Log::warning("No arguments found for post type '{$postType}'. File: " . __FILE__ . ', Function: ' . __FUNCTION__);
                break;
        }

        return $arguments;
    }

    /**
     * Prepare term ids for getArgumentX function
     * Note: Previous coder kept original and wpml_object_id_filter (icl_object_id) term ids. 
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * @todo        Previous developer task 'cache'.
     * 
     * @version     1.0.0     2018-02-19
     * 
     * @param       string              $postType                Which post type, use enum.
     * @param       string              $termType                Optional. Which term type. Default Null.
     * @param       array|string|null   $termId                  Optional. Array (multiple terms), string (single term) or null. Use enum for term ids. Default Null.
     * @param       array               $metaQuery               Optional. Additional meta query to filter posts. Default array().
     * @param       array               $orderBy                 Optional. Additional order by to order posts. Use multiple orderby syntax, see link. Default array().
     * 
     * @return      array     Array with arguments for post type Bank creditcard
     */
    private static function prepareArguments($postType, $termType, $termId, $metaQuery = array(), $orderBy = array()) {

        $taxQuery = array();
        if (!empty($termType) && !empty($termId)) {
            $term_ids = self::prepareTermIds($termId, $termType);
            $taxQuery = array(
                array(
                    'taxonomy' => $termType,
                    'terms' => $term_ids,
            ));
        }
        // else do nop

        $arguments = array(
            'post_type' => $postType,
            'post_status' => 'publish',
            'numberposts' => -1,
            'fields' => 'ids',
            'tax_query' => $taxQuery,
            'meta_query' => $metaQuery,
            'orderby' => $orderBy,
            'suppress_filters' => false,
        );

        if ($item = (int) get_query_var('item')) {
            $arguments['p'] = $item;
        };

        return $arguments;
    }

    /**
     * Prepare term ids for prepareArguments function
     * Note: Previous coder kept original and wpml_object_id_filter (icl_object_id) term ids, but they were (always) double.
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * 
     * @version     1.0.0     2018-02-19
     * 
     * @param       array|string|null   $termId                   Array (multiple terms), string (single term) or null. Use enum Bankshopper\Entities\TermId for term ids. 
     * @param       string              $termType              Which term type?
     * 
     * @return      array     Array with arguments for post type Bank creditcard
     */
    private static function prepareTermIds($termId, $termType) {

        $finalTermIds = array();

        if (!empty($termId)) {
            $finalTermIds = is_array($termId) ? $termId : (array) $termId;

            foreach ($finalTermIds as $finalTermId) {
                $finalTermIds[] = wpml_object_id_filter($finalTermId, $termType, true);
            }

            $finalTermIds = array_unique($finalTermIds);
        }


        return $finalTermIds;
    }

}
