<?php

namespace Bankshopper\Entities;

defined('ABSPATH') OR exit;

/**
 * Entity PostType, use as enum
 * 
 * Contains identifiers for PostTypes.
 * 
 * @since 2018-02-16
 * 
 * @author Piet Rol <info@preliot.nl>
 * @version 1.0
 */
abstract class PostType {

    const POST_TYPE_BANK_LOAN = 'bank-leningen';
    const POST_TYPE_BANK_ACCOUNT = 'bank-rekeningen';
    const POST_TYPE_BANK_INSURANCE = 'bank-verzekeringen';
    const POST_TYPE_BANK_BANK = 'banks';
    const POST_TYPE_BANK_CREDITCARD = 'bank-kredietkaarten';

}
/* End of file PostType.php */