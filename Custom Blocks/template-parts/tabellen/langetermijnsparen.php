<?php
$manualSortedPosts = get_post_meta( get_the_ID(), \Bankshopper\Entities\Identifier::BS_ACF_FIELD_TABLE_ORDER_OVERRIDE, true);
$posts = \Bankshopper\Controller\Table::getPosts(Bankshopper\Entities\Table::INSURANCE_LONG_TERM_SAVING);
#$bankshopperOfferteLink = get_the_permalink(17218);
$referrer='langetermijnsparen';
$type='INSURANCE_LONG_TERM_SAVING';
include( '_verzekering-tabel.php' );
