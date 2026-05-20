<?php

namespace Bankshopper\Tests;

defined('ABSPATH') OR exit;

use Bankshopper\Entities\Table;

$test = Table::getRelatedPostType(-1);
$test = Table::getRelatedPostType(null);
$test = Table::getRelatedPostType('geen bekende tabel');
$test = Table::getRelatedPostType(Table::LOAN_CAR);
$test = Table::getRelatedPostType(Table::ACCOUNT_SAVINGS);
$test = Table::getRelatedPostType(Table::INSURANCE_LONG_TERM_SAVING);
$test = Table::getRelatedPostType(Table::BANK_BIC);
$test = Table::getRelatedPostType(Table::CREDIT_CARD);
