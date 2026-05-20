<?php
$manualSortedPosts = get_post_meta( get_the_ID(), \Bankshopper\Entities\Identifier::BS_ACF_FIELD_TABLE_ORDER_OVERRIDE, true);
$posts = \Bankshopper\Controller\Table::getPosts(Bankshopper\Entities\Table::INSURANCE_SAVINGS);
#$bankshopperOfferteLink = get_the_permalink(16036);
$referrer='tak21';
$type='INSURANCE_SAVINGS';
include( '_verzekering-tabel.php' );
