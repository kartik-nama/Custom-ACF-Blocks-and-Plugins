<?php

namespace Bankshopper\libraries\admin;

defined('ABSPATH') OR exit;

/**
 * TableOrderOverride class
 * 
 * @author      Piet Rol    <info@preliot.nl>
 * @copyright   Preliot, Piet Rol
 * 
 */
class TableOrderOverride {

    /**
     * Load choices for table order override based on chosen table name on page
     * Note: This function overrides the options in ACF select 'Bankshopper\Entities\Identifier::BS_ACF_FIELD_TABLE_ORDER_OVERRIDE'. 
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * 
     * @version     1.0.0     2018-02-20
     * @version     1.1.0     2018-02-22    asort on post ids
     * 
     * @param       string    $field        ACF select field with 'choices' key
     * 
     * @return      array     Field with choices from table controller
     */
    public static function loadChoices($field) {

        $tableName = get_field(\Bankshopper\Entities\Identifier::BS_ACF_FIELD_TABLE_ON_PAGE, false, false);
        $postIds = \Bankshopper\Controller\Table::getPosts($tableName);
        
        if (is_array($postIds)) {
            $field['choices'] = array();
            foreach ($postIds as $postID) {
                $field['choices'][$postID] = get_the_title($postID);
            }
            
            asort($field['choices'], SORT_STRING | SORT_FLAG_CASE); 
        }
        // else do nothing


        return $field;
    }

}
