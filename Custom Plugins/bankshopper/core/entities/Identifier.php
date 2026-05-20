<?php
namespace Bankshopper\Entities;
defined( 'ABSPATH' ) OR exit;

/**
 * Entity Identifier, use as enum
 * 
 * Contains identifiers for IDs. Use prefixes like 'BS_value' when saving in options table.
 *
 * @since 2018-02-16
 * 
 * @author Piet Rol <info@preliot.nl>
 * @version 1.0
 */
abstract class Identifier {

    //Text domain is used for translations (no prefix needed)
    const BS_TEXT_DOMAIN = 'Bankshopper';
    
    const BS_ACF_FIELD_TABLE_ON_PAGE = 'bank-tabel';                        //Name of ACF field 'Tabel op deze pagina' in group 'Tabel'
    const BS_ACF_FIELD_TABLE_ORDER_OVERRIDE = 'table-order-override';       //Name of ACF field 'Volgorde in tabel' in group 'Tabel'
}
/* End of file Identifier.php */