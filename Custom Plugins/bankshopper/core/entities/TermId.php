<?php

namespace Bankshopper\Entities;

defined('ABSPATH') OR exit;

/**
 * Entity TermId, use as enum
 * 
 * Contains identifiers for TermId.
 * 
 * @since 2018-02-16
 * 
 * @author Piet Rol <info@preliot.nl>
 * @version 1.0
 */
abstract class TermId {

    const LOAN_CAR = 60;
    const LOAN_GREEN = 19;
    const LOAN_MORTGAGE = 34;
    const LOAN_PERSONAL = 4;
    const LOAN_RENOVATION = 61;
    const LOAN_COMBINE = 283; // ?taxonomy=bank-lening-typed //283 and 622
    const ACCOUNT_SAVINGS_CERTIFICATE = 92;
    const ACCOUNT_SAVINGS_PENSION_FUND = 93;
    const ACCOUNT_SAVINGS_SUBSCRIPTION = 62;
    const ACCOUNT_SAVINGS = 50;
    const ACCOUNT_SAVINGS_BABY = 54;
    const ACCOUNT_SAVINGS_COMPANY = 55;
    const ACCOUNT_SAVINGS_HIGHLIGHTED =  50;
    const ACCOUNT_SAVINGS_SIMULATOR = array(self::ACCOUNT_SAVINGS, self::ACCOUNT_SAVINGS_BABY, self::ACCOUNT_SAVINGS_COMPANY);
    const ACCOUNT_SAVINGS_TEST = array(self::ACCOUNT_SAVINGS, self::ACCOUNT_SAVINGS_BABY, self::ACCOUNT_SAVINGS_COMPANY);
    const ACCOUNT_SAVINGS_TERM = 77;
    const INSURANCE_LONG_TERM_SAVING = 58;
    const INSURANCE_RETIREMENT = 57;
    const INSURANCE_SAVINGS = 56;
    
    const BANK_RATING = null;
    const BANK_BIC = null;
    const BANK_BROKER = null;
    const BANK_FREE_SIGHT = null;
    const BANK_LEGACY_FILE = null;
    const BANK_TRANSFER_COSTS = null;
    
    const CREDIT_CARD = null;
}

/* End of file TermId.php */