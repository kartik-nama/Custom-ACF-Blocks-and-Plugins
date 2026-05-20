<?php

namespace Bankshopper\Entities;

defined('ABSPATH') OR exit;

/**
 * Entity TermType, use as enum
 * 
 * Contains identifiers for TermTypes.
 * 
 * @since 2018-02-19
 * 
 * @author Piet Rol <info@preliot.nl>
 * @version 1.0
 */
abstract class TermType {

    const BANK_LOAN = 'bank-lening-typed';
    const BANK_ACCOUNT = 'bank-rekening-type';
    const BANK_INSURANCE = 'bank-verzekering-type';
    const BANK_BANK = null;
    const BANK_CREDITCARD = null;
}
/* End of file TermType.php */